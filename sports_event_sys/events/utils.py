# events/utils.py
from django.contrib.auth.decorators import user_passes_test

def is_sponsor(user):
    return user.is_authenticated and user.groups.filter(name="Sponsor").exists()

sponsor_required = user_passes_test(is_sponsor, login_url="login")
