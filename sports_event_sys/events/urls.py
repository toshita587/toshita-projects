from django.urls import path
from . import views

urlpatterns = [
    path('', views.index_view, name='index'),  
    path('events/', views.event_list, name='event_list'),  
    path('register/', views.register_view, name='register'),
    path('login/', views.login_view, name='login'),
    path('logout/', views.logout_view, name='logout'),

    path('event/create/', views.event_create, name='event_create'),
    path('event/<int:pk>/edit/', views.event_update, name='event_update'),
    path('event/<int:pk>/delete/', views.event_delete, name='event_delete'),

    path('dashboard/', views.admin_dashboard, name='admin_dashboard'),  
    path("event/<int:event_id>/participate/", views.participate_event, name="participate"),
    path("participants/<int:pk>/edit/", views.participation_update, name="participant_update"),
    path("participants/<int:pk>/delete/", views.participation_delete, name="participant_delete"),
    path('leaderboard/<int:event_id>/', views.leaderboard, name='leaderboard'),
    path('add_score/<int:participant_id>/', views.add_score, name='add_score'), 
    path('event/<int:event_id>/participants/', views.event_participants, name='event_participants'),
   
    path("profile/", views.profile_update, name="profile_update"),
    # path("certificate/<int:pk>/download/", views.certificate_download, name="certificate_download"),
    # path("event/<int:event_id>/certificate/create/", views.certificate_create, name="certificate_create"),
     path('generate-certificates/<int:event_id>/', views.generate_certificates, name='generate_certificates'),
     path("sponsor/events/create/", views.sponsor_create_event, name="sponsor_create_event"),
    
    path("sponsor/events/", views.sponsor_event_list, name="sponsor_event_list"),
    path("sponsor/events/<int:event_id>/manage/", views.sponsor_manage_event, name="sponsor_manage_event"),
    path("pending-events/", views.pending_events, name="pending_events"),
    path("pending-events/approve/<int:event_id>/", views.approve_event, name="approve_event"),
    path("pending-events/reject/<int:event_id>/", views.reject_event, name="reject_event"),
    path('event/<int:event_id>/send-schedule/', views.send_schedule_for_event, name='send_schedule_for_event'),
]


