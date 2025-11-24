from django.db import models
from django.contrib.auth.models import User
from imagekit.models import ImageSpecField
from imagekit.processors import ResizeToFill

class Event(models.Model):
    STATUS_CHOICES = (
        ('DRAFT', 'Draft'),
        ('PENDING', 'Pending Approval'),
        ('APPROVED', 'Approved'),
        ('REJECTED', 'Rejected'),
    )
    SPONSOR_PACKAGE_CHOICES = (
    ("Gold", "Gold Sponsor – ₹10,000"),
    ("Silver", "Silver Sponsor – ₹5,000"),
    ("Bronze", "Bronze Sponsor – ₹2,000"),
)
    name = models.CharField(max_length=100)
    date = models.DateField()
    time = models.TimeField(null=True, blank=True)  
    location = models.CharField(max_length=200)
    description = models.TextField()
    manager = models.ForeignKey(User, on_delete=models.SET_NULL, null=True, blank=True, related_name='managed_events')
    sponsor_package = models.CharField(max_length=20, choices=SPONSOR_PACKAGE_CHOICES, default="Bronze")
    status = models.CharField(max_length=20, choices=STATUS_CHOICES, default='DRAFT')
    created_by = models.ForeignKey(User, on_delete=models.CASCADE)
    poster = models.ImageField(upload_to='event_posters/', blank=True, null=True)
    poster_thumb = ImageSpecField(
        source='poster',
        processors=[ResizeToFill(400, 200)],  # width x height thumbnail
        format='JPEG',
        options={'quality': 75}
    )

    def __str__(self):
        return self.name
    
class Participation(models.Model):
    event = models.ForeignKey(Event, on_delete=models.CASCADE, related_name="participations")
    user = models.ForeignKey(User, on_delete=models.CASCADE)
    team_name = models.CharField(max_length=200)
    team_members = models.TextField(
        help_text="Enter names of all team members",
        blank=True,   # allow empty in forms
        null=True     # allow NULL in DB
    )
    semester = models.CharField(max_length=50)
    course = models.CharField(max_length=100)
    registered_at = models.DateTimeField(auto_now_add=True)

    class Meta:
        unique_together = ('event', 'user')

    def __str__(self):
        return f"{self.user.username} - {self.event.name}"

class Score(models.Model):
    participant = models.ForeignKey(Participation, on_delete=models.CASCADE, related_name="scores")
    round_number = models.PositiveIntegerField()
    score = models.PositiveIntegerField(default=0)
    updated_at = models.DateTimeField(auto_now=True)

    class Meta:
        unique_together = ('participant', 'round_number')

    def __str__(self):
        return f"{self.participant.user.username} - Round {self.round_number}: {self.score}"

    

class Certificate(models.Model):
    participation = models.OneToOneField(
        Participation, on_delete=models.CASCADE, related_name="certificate"
    )
    title = models.CharField(max_length=200, default="Certificate")
    file = models.FileField(upload_to="certificates/")
    issued_at = models.DateTimeField(auto_now_add=True)

    def __str__(self):
        return f"{self.participation.user.username} – {self.participation.event.name}"

    
    