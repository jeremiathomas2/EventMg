<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\ContributionClass;
use App\Models\Contribution;
use App\Models\Payment;
use App\Models\Invitation;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function dashboard()
    {
        $events = Event::all();
        $guests = Guest::all();
        $contributions = Contribution::all();
        return view('app.dashboard', compact('events', 'guests', 'contributions'));
    }

    // Event Management
    public function eventsAll()
    {
        $events = Event::all();
        return view('app.events.all', compact('events'));
    }

    public function eventsCreate()
    {
        return view('app.events.create');
    }

    public function eventsArchived()
    {
        $events = Event::where('status', 'archived')->get();
        return view('app.events.archived', compact('events'));
    }

    public function eventsTemplates()
    {
        return view('app.events.templates');
    }

    // Guest Management
    public function guestsAll()
    {
        $guests = Guest::with('contributionClass')->get();
        return view('app.guests.all', compact('guests'));
    }

    public function guestsImport()
    {
        return view('app.guests.import');
    }

    public function guestsCategories()
    {
        return view('app.guests.categories');
    }

    public function guestsRsvp()
    {
        $attendances = Attendance::with('guest')->get();
        return view('app.guests.rsvp', compact('attendances'));
    }

    // SMS Invitations
    public function smsCompose()
    {
        return view('app.sms.compose');
    }

    public function smsTemplates()
    {
        return view('app.sms.templates');
    }

    public function smsTracking()
    {
        $invitations = Invitation::all();
        return view('app.sms.tracking', compact('invitations'));
    }

    public function smsSchedule()
    {
        return view('app.sms.schedule');
    }

    // WhatsApp Cards
    public function whatsappGenerator()
    {
        return view('app.whatsapp.generator');
    }

    public function whatsappTemplates()
    {
        return view('app.whatsapp.templates');
    }

    public function whatsappDistribution()
    {
        return view('app.whatsapp.distribution');
    }

    // RSVP Confirmation
    public function rsvp()
    {
        $attendances = Attendance::with('guest')->get();
        return view('app.rsvp', compact('attendances'));
    }

    // Contribution Management
    public function contribClasses()
    {
        $classes = ContributionClass::all();
        return view('app.contrib.classes', compact('classes'));
    }

    public function contribPlanning()
    {
        return view('app.contrib.planning');
    }

    public function contribTracking()
    {
        $contributions = Contribution::with('guest', 'contributionClass')->get();
        return view('app.contrib.tracking', compact('contributions'));
    }

    public function contribInstallments()
    {
        return view('app.contrib.installments');
    }

    // Payment Gateway
    public function paymentsLinks()
    {
        return view('app.payments.links');
    }

    public function paymentsMethods()
    {
        return view('app.payments.methods');
    }

    public function paymentsVerification()
    {
        return view('app.payments.verification');
    }

    public function paymentsReceipts()
    {
        $payments = Payment::all();
        return view('app.payments.receipts', compact('payments'));
    }

    // Follow-Ups
    public function followups()
    {
        return view('app.followups');
    }

    // Calendar Sync
    public function calendar()
    {
        return view('app.calendar');
    }

    // Reports & Analytics
    public function reportsFinancial()
    {
        return view('app.reports.financial');
    }

    public function reportsAttendance()
    {
        return view('app.reports.attendance');
    }

    public function reportsEvent()
    {
        return view('app.reports.event');
    }

    // Notifications
    public function notifications()
    {
        return view('app.notifications');
    }

    // User Management
    public function usersAll()
    {
        $users = User::all();
        return view('app.users.all', compact('users'));
    }

    public function usersRoles()
    {
        return view('app.users.roles');
    }

    // Settings
    public function settings()
    {
        return view('app.settings');
    }
}
