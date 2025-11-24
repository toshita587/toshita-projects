# events/admin.py

from django.contrib import admin
from django.conf import settings
from django.core.mail import EmailMessage
from django.template.loader import render_to_string
from django.utils.html import strip_tags
from django.contrib import messages
from django.urls import reverse
import os

from .models import Event, Participation, Score


@admin.register(Event)
class EventAdmin(admin.ModelAdmin):
    list_display = ('name', 'date', 'status', 'created_by', 'manager')
    list_filter = ('status', 'date')
    actions = ["approve_and_assign", "send_schedule_to_participants"]

    # ---- ACTION 1: Approve event and assign manager ----
    def approve_and_assign(self, request, queryset):
        for ev in queryset:
            ev.status = 'APPROVED'
            if not ev.manager and ev.created_by:
                ev.manager = ev.created_by
            ev.save()
        self.message_user(request, "Events approved & manager assigned successfully.")
    approve_and_assign.short_description = "Approve event(s) & assign manager"

    # ---- ACTION 2: Send schedule email ----
    def send_schedule_to_participants(self, request, queryset):
        total_attempts = 0
        total_sent = 0
        total_errors = 0

        for ev in queryset:
            # all participations for this event
            parts = ev.participations.select_related("user").all()
            # count intended recipients
            recipients = [p.user for p in parts if p.user and p.user.email]
            total_attempts += len(recipients)

            for p in parts:
                user = p.user
                if not user or not user.email:
                    continue

                # build context for email template
                context = {
                    "participant": p,
                    "event": ev,
                    "manager": ev.manager,
                    # fallback URL; adjust if you have a named detail view
                    "event_url": request.build_absolute_uri(f"/event/{ev.id}/"),
                }

                # render html and plain text
                html_message = render_to_string("emails/event_schedule.html", context)
                plain_message = strip_tags(html_message)
                subject = f"Schedule for {ev.name}"

                from_email = getattr(settings, "DEFAULT_FROM_EMAIL", None)

                email = EmailMessage(
                    subject=subject,
                    body=plain_message,
                    from_email=from_email,
                    to=[user.email],
                )
                email.attach_alternative(html_message, "text/html")

                # Attach poster file if available on local filesystem
                if ev.poster:
                    try:
                        poster_path = ev.poster.path
                        if os.path.exists(poster_path):
                            email.attach_file(poster_path)
                    except Exception:
                        # storage backend may not expose .path (e.g. remote storage),
                        # in that case we skip attachment
                        pass

                try:
                    email.send(fail_silently=False)
                    total_sent += 1
                except Exception as exc:
                    total_errors += 1
                    # console log for debugging
                    print(f"Email send error for {user.email}: {exc}")

        self.message_user(request, f"Tried: {total_attempts} | Sent: {total_sent} | Errors: {total_errors}")
    send_schedule_to_participants.short_description = "Send schedule email to participants"


# ---- Other models ----

@admin.register(Participation)
class ParticipationAdmin(admin.ModelAdmin):
    list_display = ('user', 'event', 'team_name', 'registered_at')
    list_filter = ('event',)


@admin.register(Score)
class ScoreAdmin(admin.ModelAdmin):
    list_display = ('participant', 'round_number', 'score', 'updated_at')
    list_filter = ('round_number',)
