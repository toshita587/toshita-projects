# events/views.py

from django.shortcuts import render, redirect, get_object_or_404
from django.contrib.auth import authenticate, login, logout
from django.contrib.auth.decorators import login_required, user_passes_test
from django.utils import timezone
from django.db.models import Sum, Exists, OuterRef, Q
from django.http import HttpResponse
from django.contrib import messages
from django.conf import settings
from django.template.loader import render_to_string
from django.core.files.base import ContentFile
from django.core.mail import EmailMessage
from io import BytesIO
from xhtml2pdf import pisa
from django.utils.html import strip_tags
import os

from .forms import RegisterForm, EventForm, ParticipationForm, ScoreForm, ProfileForm
from .models import Event, Participation, Score, Certificate

from django.contrib.auth.models import Group
from django.core.mail import EmailMultiAlternatives
    

# ---------------------- PUBLIC VIEWS ----------------------

def index_view(request):
    today = timezone.now().date()

    upcoming_fixtures = (
        Event.objects.filter(date__gte=today)
        .order_by('date')[:5]
    )

    todays_events = Event.objects.filter(date=today)

    # Top results for each event today
    results = []
    for event in todays_events:
        top_scores = (
            Participation.objects.filter(event=event)
            .annotate(total_score=Sum('scores__score'))
            .order_by('-total_score')[:3]
        )

        if top_scores.exists():
            result_list = []
            for p in top_scores:
                participant_name = p.user.username if p.user else p.team_name
                result_list.append(f"{participant_name} — {p.total_score} Goals")
            results.append({'event_name': event.name, 'results': result_list})

    leaderboard = (
        Participation.objects.filter(event__date=today)
        .annotate(total_score=Sum('scores__score'))
        .order_by('-total_score')[:5]
    )

    context = {
        'upcoming_fixtures': upcoming_fixtures,
        'results': results,
        'leaderboard': leaderboard,
        'total_events': Event.objects.count(),
        'upcoming_events': Event.objects.filter(date__gte=today).count(),
        'total_participants': Participation.objects.count(),
    }

    return render(request, 'index.html', context)



# ... other imports ...

def register_view(request):
    if request.method == 'POST':
        form = RegisterForm(request.POST)
        if form.is_valid():
            user = form.save()  # saves the new User
            # If user selected sponsor, add to Sponsor group
            if form.cleaned_data.get("is_sponsor"):
                sponsor_group, created = Group.objects.get_or_create(name="Sponsor")
                user.groups.add(sponsor_group)
            return redirect('login')
        else:
            print("❌ Registration errors:", form.errors)
    else:
        form = RegisterForm()

    return render(request, 'register.html', {'form': form})


def login_view(request):
    error = None
    if request.method == 'POST':
        username = request.POST.get('username')
        password = request.POST.get('password')

        user = authenticate(request, username=username, password=password)

        if user:
            login(request, user)
            if user.is_superuser:
                return redirect('admin_dashboard')
            return redirect('event_list')
        else:
            error = "Invalid username or password."

    return render(request, 'login.html', {'error': error})


def logout_view(request):
    logout(request)
    return redirect('index')


# ---------------------- EVENT LIST ----------------------

def event_list(request):
    today = timezone.now().date()
    q = request.GET.get("q", "").strip()

    events_qs = Event.objects.all().order_by("date")

    if q:
        events_qs = events_qs.filter(
            Q(name__icontains=q) | Q(location__icontains=q)
        )

    has_scores_subq = Score.objects.filter(participant__event=OuterRef("pk"))
    events = events_qs.annotate(has_scores=Exists(has_scores_subq))

    if request.user.is_authenticated:
        my_participations = (
            Participation.objects.filter(user=request.user)
            .select_related("event")
            .prefetch_related("scores")
            .order_by("event__date")
        )

        my_certificates = (
            Certificate.objects.filter(participation__user=request.user)
            .select_related("participation__event")
            .order_by("-issued_at")
        )
        # <- add this line:
        is_sponsor = request.user.groups.filter(name="Sponsor").exists()
    else:
        my_participations = Participation.objects.none()
        my_certificates = Certificate.objects.none()
        is_sponsor = False

    scored_event_ids = list(
        events.filter(has_scores=True).values_list("id", flat=True)
    )

    context = {
        "events": events,
        "my_participations": my_participations,
        "my_certificates": my_certificates,
        "scored_event_ids": scored_event_ids,
        "today": today,
        "q": q,
        "is_sponsor": is_sponsor,   # <-- include it here
    }

    return render(request, "event_list.html", context)


# ---------------------- ADMIN CHECK ----------------------

def is_admin(user):
    return user.is_superuser   # or user.is_staff if you want


# ---------------------- ADMIN EVENT CRUD ----------------------

@login_required
@user_passes_test(is_admin)
def event_create(request):
    if request.method == 'POST':
        form = EventForm(request.POST, request.FILES)
        if form.is_valid():
            event = form.save(commit=False)

            if event.date < timezone.now().date():
                messages.error(request, "Event date cannot be in the past.")
                return redirect('event_create')

            event.created_by = request.user
            event.save()
            return redirect('event_list')
    else:
        form = EventForm()

    return render(request, 'event_form.html', {'form': form})


@login_required
@user_passes_test(is_admin)
def event_update(request, pk):
    event = get_object_or_404(Event, pk=pk)

    if request.method == 'POST':
        form = EventForm(request.POST, request.FILES, instance=event)
        if form.is_valid():
            form.save()
            return redirect('event_list')
    else:
        form = EventForm(instance=event)

    return render(request, 'event_form.html', {'form': form})


@login_required
@user_passes_test(is_admin)
def event_delete(request, pk):
    event = get_object_or_404(Event, pk=pk)

    if request.method == 'POST':
        event.delete()
        return redirect('admin_dashboard')

    return render(request, 'event_confirm_delete.html', {'event': event})


# ---------------------- ADMIN DASHBOARD ----------------------

@login_required
@user_passes_test(is_admin)
def admin_dashboard(request):
    events = Event.objects.all()
    participants = Participation.objects.all()
    pending_count = Event.objects.filter(status="PENDING").count()
    context = {
        'events': events,
        'participants': participants,
        'participants_count': participants.count(),
        'upcoming_events_count': events.filter(date__gte=timezone.now().date()).count(),
        'year': timezone.now().year,
        'pending_count': pending_count,    # <-- add this
    }
    return render(request, 'admin_dashboard.html', context)


# ---------------------- PARTICIPATION ----------------------

@login_required
def participate_event(request, event_id):
    event = get_object_or_404(Event, pk=event_id)

    if event.date < timezone.now().date():
        messages.error(request, "You cannot register for a past event.")
        return redirect('event_list')

    if Participation.objects.filter(event=event, user=request.user).exists():
        messages.warning(request, "You have already registered for this event.")
        return redirect('event_list')

    already_on_date = Participation.objects.filter(
        user=request.user,
        event__date=event.date
    ).exists()

    if request.method == "POST":
        form = ParticipationForm(request.POST)
        if form.is_valid():
            participation = form.save(commit=False)
            participation.event = event
            participation.user = request.user
            participation.save()
            messages.success(request, f"You successfully registered for {event.name}")
            return redirect('event_list')
    else:
        form = ParticipationForm()

    return render(request, 'participation_form.html', {
        'form': form,
        'event': event,
        'already_on_date': already_on_date
    })


@login_required
@user_passes_test(is_admin)
def participation_update(request, pk):
    participation = get_object_or_404(Participation, pk=pk)

    if request.method == "POST":
        form = ParticipationForm(request.POST, instance=participation)
        if form.is_valid():
            form.save()
            return redirect('admin_dashboard')
    else:
        form = ParticipationForm(instance=participation)

    return render(request, 'participation_update.html', {'form': form, 'participation': participation})


@login_required
@user_passes_test(is_admin)
def participation_delete(request, pk):
    participation = get_object_or_404(Participation, pk=pk)

    if request.method == "POST":
        participation.delete()
        return redirect('admin_dashboard')

    return render(request, 'participation_confirm_delete.html', {'participation': participation})


# ---------------------- SCORES ----------------------

@login_required
@user_passes_test(is_admin)
def add_score(request, participant_id):
    participant = get_object_or_404(Participation, id=participant_id)

    if request.method == 'POST':
        form = ScoreForm(request.POST)
        if form.is_valid():
            score = form.save(commit=False)
            score.participant = participant
            score.save()
            return redirect('leaderboard', event_id=participant.event.id)
    else:
        form = ScoreForm()

    return render(request, 'add_score.html', {'form': form, 'participant': participant})


@login_required
@user_passes_test(is_admin)
def event_participants(request, event_id):
    event = get_object_or_404(Event, id=event_id)

    participants = (
        Participation.objects.filter(event=event)
        .annotate(total_score=Sum('scores__score'))
    )

    return render(request, 'event_participants.html', {
        'event': event,
        'participants': participants
    })


def leaderboard(request, event_id):
    participants = (
        Participation.objects.filter(event_id=event_id)
        .annotate(total_score=Sum('scores__score'))
        .order_by('-total_score')
    )

    return render(request, 'leaderboard.html', {'participants': participants})


# ---------------------- PROFILE ----------------------

@login_required
def profile_update(request):
    if request.method == "POST":
        form = ProfileForm(request.POST, instance=request.user)
        if form.is_valid():
            form.save()
            messages.success(request, "Profile updated successfully.")
            return redirect("event_list")
    else:
        form = ProfileForm(instance=request.user)

    return render(request, "profile_update.html", {"form": form})


# ---------------------- CERTIFICATES ----------------------

@login_required
@user_passes_test(is_admin)
def generate_certificates(request, event_id):
    event = get_object_or_404(Event, id=event_id)

    old_certs = Certificate.objects.filter(participation__event=event)
    for cert in old_certs:
        cert.file.delete(save=False)
    old_certs.delete()

    participations = (
        Participation.objects.filter(event=event)
        .annotate(total_score=Sum("scores__score"))
        .order_by("-total_score")
    )

    top_three = list(participations[:3])

    for p in participations:
        cert_title = "Winner Certificate" if p in top_three else "Participation Certificate"

        html = render_to_string(
            "certificate_template.html",
            {"participation": p, "event": event, "cert_title": cert_title}
        )

        pdf_file = BytesIO()
        pisa.CreatePDF(html, dest=pdf_file)

        certificate, created = Certificate.objects.get_or_create(
            participation=p,
            defaults={"title": cert_title}
        )

        certificate.file.save(
            f"{p.team_name}_{event.name}.pdf",
            ContentFile(pdf_file.getvalue()),
            save=False
        )

        certificate.title = cert_title
        certificate.save()

    return HttpResponse(f"✅ Certificates for '{event.name}' generated successfully!")


# events/views.py  (append near other views)
from django.http import HttpResponseForbidden
from .forms import SponsorEventForm
from .utils import sponsor_required

@login_required
@sponsor_required
def sponsor_create_event(request):
    if request.method == "POST":
        form = SponsorEventForm(request.POST, request.FILES)
        if form.is_valid():
            ev = form.save(commit=False)
            ev.created_by = request.user      # ensure creator set
            ev.status = 'PENDING'             # ensure pending status
            ev.save()
            messages.success(request, "Event submitted for admin approval.")
            return redirect('sponsor_event_list')   # or event_list
        else:
            # Log errors so you can see them in server console
            print("SponsorEventForm errors:", form.errors)   # dev log
            # also show errors to user via messages (human-readable)
            messages.error(request, "Please fix the errors below.")
    else:
        form = SponsorEventForm()

    return render(request, "events/sponsor_create_event.html", {"form": form})

@login_required
@sponsor_required
def sponsor_event_list(request):
    created = Event.objects.filter(created_by=request.user)
    managed = Event.objects.filter(manager=request.user)
    return render(request, "events/sponsor_event_list.html", {"created": created, "managed": managed})

@login_required
@sponsor_required
def sponsor_manage_event(request, event_id):
    event = get_object_or_404(Event, pk=event_id)
    # Only allow management if admin approved and this user is manager
    if event.status != 'APPROVED' or event.manager != request.user:
        return HttpResponseForbidden("You don't have permission to manage this event.")
    if request.method == "POST":
        form = SponsorEventForm(request.POST, request.FILES, instance=event)
        if form.is_valid():
            form.save()
            messages.success(request, "Event updated.")
            return redirect('events:sponsor_event_list')
    else:
        form = SponsorEventForm(instance=event)

    participants = event.participations.select_related("user").all()
    return render(request, "events/sponsor_manage_event.html", {
        "form": form, "event": event, "participants": participants
    })

from django.shortcuts import redirect
from django.contrib import messages

@login_required
@user_passes_test(is_admin)
def pending_events(request):
    pending = Event.objects.filter(status="PENDING")
    return render(request, "pending_events.html", {"pending_events": pending})

@login_required
@user_passes_test(is_admin)
def approve_event(request, event_id):
    # approve single event
    ev = get_object_or_404(Event, pk=event_id, status="PENDING")
    ev.status = "APPROVED"
    if not ev.manager and ev.created_by:
        ev.manager = ev.created_by
    ev.save()
    # optional: notify sponsor via email
    if ev.created_by and ev.created_by.email:
        try:
            send_mail(
                subject=f"Your event '{ev.name}' is approved",
                message=f"Hello {ev.created_by.get_full_name() or ev.created_by.username},\n\n"
                        f"Your event '{ev.name}' has been approved. You are now the manager for this event.\n\n"
                        "Regards,\nAdmin",
                from_email=None,
                recipient_list=[ev.created_by.email],
                fail_silently=True,
            )
        except Exception:
            pass
    messages.success(request, f"Event '{ev.name}' approved.")
    return redirect("pending_events")

@login_required
@user_passes_test(is_admin)
def reject_event(request, event_id):
    ev = get_object_or_404(Event, pk=event_id, status="PENDING")
    ev.status = "REJECTED"
    ev.save()
    # optional: notify sponsor about rejection
    if ev.created_by and ev.created_by.email:
        try:
            send_mail(
                subject=f"Your event '{ev.name}' has been rejected",
                message=f"Hello {ev.created_by.get_full_name() or ev.created_by.username},\n\n"
                        f"Your event '{ev.name}' was not approved. Please contact admin for details.\n\n"
                        "Regards,\nAdmin",
                from_email=None,
                recipient_list=[ev.created_by.email],
                fail_silently=True,
            )
        except Exception:
            pass
    messages.info(request, f"Event '{ev.name}' rejected.")
    return redirect("pending_events")

from django.http import HttpResponseForbidden, HttpResponse
from django.core.mail import send_mail
import csv
from django.utils.encoding import smart_str

@login_required
def sponsor_manage_event(request, event_id):
    event = get_object_or_404(Event, pk=event_id)

    # Only allow the manager (sponsor) to manage, and only for approved events
    if event.manager != request.user or event.status != "APPROVED":
        return HttpResponseForbidden("You don't have permission to manage this event.")

    # Edit form handling
    if request.method == "POST" and 'save_event' in request.POST:
        form = SponsorEventForm(request.POST, request.FILES, instance=event)
        if form.is_valid():
            form.save()
            messages.success(request, "Event updated.")
            return redirect("sponsor_manage_event", event_id=event.id)
        else:
            messages.error(request, "Please fix the errors below.")
    else:
        form = SponsorEventForm(instance=event)

    # Send schedule email to all participants
    if request.method == "POST" and 'send_schedule' in request.POST:
        participants = event.participations.select_related("user").all()
        sent = 0
        for p in participants:
            if p.user and p.user.email:
                subject = f"Schedule: {event.name}"
                body = f"Hello {p.user.get_full_name() or p.user.username},\n\nEvent: {event.name}\nDate: {event.date}\nTime: {event.time}\nVenue: {event.location}\n\nPlease arrive 30 minutes early.\n\nRegards,\n{request.user.get_full_name() or request.user.username}"
                try:
                    send_mail(subject, body, None, [p.user.email], fail_silently=True)
                    sent += 1
                except Exception:
                    pass
        messages.success(request, f"Attempted to send schedule to {sent} participants.")
        return redirect("sponsor_manage_event", event_id=event.id)

    # Download CSV of participants
    if request.method == "POST" and 'download_csv' in request.POST:
        participants = event.participations.select_related("user").all()
        response = HttpResponse(content_type='text/csv')
        response['Content-Disposition'] = f'attachment; filename=participants_event_{event.id}.csv'
        writer = csv.writer(response)
        writer.writerow(['username','full_name','email','team_name','team_members','semester','course','registered_at'])
        for p in participants:
            writer.writerow([
                p.user.username if p.user else "",
                p.user.get_full_name() if p.user else "",
                p.user.email if p.user else "",
                smart_str(p.team_name),
                smart_str(p.team_members or ""),
                p.semester,
                p.course,
                p.registered_at,
            ])
        return response

    participants = event.participations.select_related("user").order_by('registered_at')

    context = {
        "event": event,
        "form": form,
        "participants": participants,
    }
    return render(request, "events/sponsor_manage_event.html", context)




def is_admin(user):
    return user.is_superuser

@login_required
@user_passes_test(is_admin)
def send_schedule_for_event(request, event_id):
    """
    Admin-only view: send schedule email to all participants of the event.
    Uses EmailMultiAlternatives so we can attach HTML alternative + files.
    """
    if request.method != "POST":
        messages.error(request, "Invalid request method.")
        return redirect('admin_dashboard')

    event = get_object_or_404(Event, id=event_id)
    parts = event.participations.select_related("user").all()

    attempted = 0
    sent = 0
    errors = 0

    for p in parts:
        user = p.user
        if not user or not user.email:
            continue
        attempted += 1

        context = {
            "participant": p,
            "event": event,
            "manager": event.manager,
            "event_url": request.build_absolute_uri(f"/event/{event.id}/"),
        }
        html_message = render_to_string("emails/event_schedule.html", context)
        plain_message = strip_tags(html_message)
        subject = f"Schedule for {event.name}"
        from_email = getattr(settings, "DEFAULT_FROM_EMAIL", None)

        # Use EmailMultiAlternatives so we can attach HTML alt
        email = EmailMultiAlternatives(
            subject=subject,
            body=plain_message,
            from_email=from_email,
            to=[user.email],
        )
        email.attach_alternative(html_message, "text/html")

        # Attach poster if available on local filesystem
        if event.poster:
            try:
                poster_path = event.poster.path
                if os.path.exists(poster_path):
                    email.attach_file(poster_path)
            except Exception:
                # storage backend may not expose .path (e.g. remote storage), skip
                pass

        try:
            email.send(fail_silently=False)
            sent += 1
        except Exception as exc:
            errors += 1
            # optional: log exception for debugging
            print(f"Email send error for {user.email}: {exc}")

    messages.success(request, f"Attempted: {attempted} • Sent: {sent} • Errors: {errors}")
    return redirect('admin_dashboard')