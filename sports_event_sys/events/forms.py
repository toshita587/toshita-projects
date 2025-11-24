# events/forms.py
from django import forms
from django.contrib.auth.forms import UserCreationForm
from django.contrib.auth.models import User
from .models import Event,Score,Participation,Certificate

class RegisterForm(UserCreationForm):
    email = forms.EmailField()
    is_sponsor = forms.BooleanField(required=False, label="Register as Sponsor")

    class Meta:
        model = User
        fields = ['username', 'email', 'password1', 'password2']
        help_texts = {
    'username': "Choose a unique username.",
    'password1': "Use a strong password.",
    'password2': "Re-enter the same password.",
}

    

    class Meta:
        model = User
        fields = ("username", "email", "password1", "password2", "is_sponsor")


class EventForm(forms.ModelForm):
    class Meta:
        model = Event
        fields = ['name', 'date', 'time', 'location', 'description', 'poster']  
        widgets = {
            'date': forms.DateInput(attrs={'type': 'date'}),
            'time': forms.TimeInput(attrs={'type': 'time'}),  
        }

    
class ParticipationForm(forms.ModelForm):
    class Meta:
        model = Participation
        fields = ['team_name', 'team_members', 'semester', 'course']
        labels = {
            'team_name': "Team Name / Participant Name",
            'team_members': "Team Members (optional)",
        }
        widgets = {
            'team_members': forms.Textarea(attrs={'rows': 3}),
        }

    def __init__(self, *args, **kwargs):
        super().__init__(*args, **kwargs)
        self.fields['team_members'].required = False


class ScoreForm(forms.ModelForm):
    class Meta:
        model = Score
        fields = ['round_number', 'score']
 
 
class ProfileForm(forms.ModelForm):
    class Meta:
        model = User
        fields = ["first_name", "last_name", "email"]
        
        
class SponsorEventForm(forms.ModelForm):
    class Meta:
        model = Event
        fields = ["name", "date", "time", "location", "description","sponsor_package", "poster"]
        widgets = {
            'date': forms.DateInput(attrs={'type': 'date'}),
            'time': forms.TimeInput(attrs={'type': 'time'}),  
        }

