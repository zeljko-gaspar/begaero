<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    // PAGES

    // home
    public function home()
    {
        return view('pages.home');
    }
    public function paletes()
    {
        $maxTransactions = 100;
        $spediters = ["Milšped", "MM", "Transfera", "Magacin"];
        return view('pages.paletes', compact('spediters', 'maxTransactions'));
    }
    public function notes()
    {
        return view('pages.notes');
    }
    public function billingExport()
    {
        return view('pages.billing-export');
    }
    public function billingImport()
    {
        return view('pages.billing-import');
    }
    public function commute()
    {
        return view('pages.commute');
    }
    public function delivery()
    {
        return view('pages.delivery');
    }
    public function pir()
    {
        return view('pages.pir');
    }
    public function tracing()
    {
        return view('pages.tracing');
    }
    public function gatepass()
    {
        return view('pages.gatepass');
    }
    public function mail()
    {
        return view('pages.mail');
    }
    public function workingHours()
    {
        return view('pages.working-hours');
    }
    public function earnings()
    {
        return view('pages.earnings');
    }
    public function flights()
    {
        return view('pages.flights');
    }
    public function declarations()
    {
        return view('pages.declarations');
    }

    public function uld()
    {
        return view('pages.uld');
    }
    public function locations()
    {
        return view('pages.locations');
    }
    public function import()
    {
        return view('pages.import');
    }
    public function flightAnnouncementsExport()
    {
        $flightsData = [
            "LH1411" => ["time" => "13:40", "prefix" => "020", "destination" => "FRA"],
            "LH1413" => ["time" => "16:45", "prefix" => "020", "destination" => "FRA"],
            "LH1415" => ["time" => "06:10", "prefix" => "020", "destination" => "FRA"],
            "LH1735" => ["time" => "13:00", "prefix" => "020", "destination" => "MUC"],
            "LH1737" => ["time" => "17:10", "prefix" => "020", "destination" => "MUC"],
            "OS736" => ["time" => "11:05", "prefix" => "020", "destination" => "VIE"],
            "LX1413" => ["time" => "09:25", "prefix" => "724", "destination" => "ZRH"],
            "LX1417" => ["time" => "14:45", "prefix" => "724", "destination" => "ZRH"],
            "LX1419" => ["time" => "19:57", "prefix" => "724", "destination" => "ZRH"],
            "QY943" => ["time" => "19:15", "prefix" => "615", "destination" => "PSA"],
            "QY947" => ["time" => "20:27", "prefix" => "615", "destination" => "MXP"],
            "TK1080" => ["time" => "16:00", "prefix" => "235", "destination" => "IST"],
            "HU7970" => ["time" => "11:00", "prefix" => "880", "destination" => "PEK"],
            "LO572" => ["time" => "14:00", "prefix" => "080", "destination" => "WAW"],
            "LO574" => ["time" => "17:15", "prefix" => "080", "destination" => "WAW"],
            "PC372" => ["time" => "11:31", "prefix" => "624", "destination" => "SAW"],
            "PC374" => ["time" => "16:50", "prefix" => "624", "destination" => "SAW"],
            "KL1982" => ["time" => "06:00", "prefix" => "074", "destination" => "AMS"],
            "KL1984" => ["time" => "12:45", "prefix" => "074", "destination" => "AMS"],
            "DY1955" => ["time" => "20:35", "prefix" => "328", "destination" => "OSL"],
            "JU*" => ["time" => "00:00", "prefix" => "115", "destination" => "BEG"]
        ];
        $today = date("d.m.Y");
        return view('pages.flight-export', compact('flightsData', 'today'));
    }
    public function flightImports()
    {
        $today = now()->format('Y-m-d');
        $flightsData = [
            "JU131" => ["arrival_time" => "12:50", "origin" => "SVO"],
            "JU133" => ["arrival_time" => "22:20", "origin" => "SVO"],
            "JU135" => ["arrival_time" => "00:55", "origin" => "SVO"],
            "JU137" => ["arrival_time" => "05:00", "origin" => "SVO"],
            "JU143" => ["arrival_time" => "16:20", "origin" => "BUD"],
            "JU145" => ["arrival_time" => "23:00", "origin" => "BUD"],
            "JU175" => ["arrival_time" => "00:05", "origin" => "PRG"],
            "JU211" => ["arrival_time" => "10:10", "origin" => "LHR"],
            "JU215" => ["arrival_time" => "17:10", "origin" => "LHR"],
            "JU241" => ["arrival_time" => "12:25", "origin" => "CDG"],
            "JU243" => ["arrival_time" => "22:50", "origin" => "CDG"],
            "JU261" => ["arrival_time" => "12:15", "origin" => "AMS"],
            "JU263" => ["arrival_time" => "22:40", "origin" => "AMS"],
            "JU293" => ["arrival_time" => "23:15", "origin" => "HAM"],
            "JU315" => ["arrival_time" => "22:10", "origin" => "VIE"],
            "JU331" => ["arrival_time" => "11:10", "origin" => "ZRH"],
            "JU351" => ["arrival_time" => "11:45", "origin" => "FRA"],
            "JU353" => ["arrival_time" => "22:15", "origin" => "FRA"],
            "JU357" => ["arrival_time" => "22:10", "origin" => "BER"],
            "JU383" => ["arrival_time" => "23:05", "origin" => "ARN"],
            "JU401" => ["arrival_time" => "11:05", "origin" => "FCO"],
            "JU405" => ["arrival_time" => "22:10", "origin" => "FCO"],
            "JU417" => ["arrival_time" => "11:10", "origin" => "MXP"],
            "JU419" => ["arrival_time" => "22:45", "origin" => "MXP"],
            "JU423" => ["arrival_time" => "17:15", "origin" => "IST"],
            "JU427" => ["arrival_time" => "05:00", "origin" => "IST"],
            "JU483" => ["arrival_time" => "19:30", "origin" => "LCA"],
            "JU485" => ["arrival_time" => "23:05", "origin" => "LCA"],
            "JU487" => ["arrival_time" => "05:45", "origin" => "LCA"],
            "JU501" => ["arrival_time" => "04:45", "origin" => "JFK"],
            "JU569" => ["arrival_time" => "04:45", "origin" => "OPO"],
            "JU573" => ["arrival_time" => "21:30", "origin" => "MAD"],
            "JU585" => ["arrival_time" => "21:50", "origin" => "BCN"],
            "JU591" => ["arrival_time" => "12:35", "origin" => "VLC"],
            "JU593" => ["arrival_time" => "23:40", "origin" => "VLC"],
            "JU605" => ["arrival_time" => "21:25", "origin" => "ZAG"],
            "JU625" => ["arrival_time" => "22:10", "origin" => "LJU"],
            "JU661" => ["arrival_time" => "09:04", "origin" => "TGD"],
            "JU663" => ["arrival_time" => "16:13", "origin" => "TGD"],
            "JU665" => ["arrival_time" => "22:35", "origin" => "TGD"],
            "JU987" => ["arrival_time" => "14:55", "origin" => "PVG"],
            "JU989" => ["arrival_time" => "04:25", "origin" => "CAN"],
            "JU797" => ["arrival_time" => "05:10", "origin" => "SKP"],
            "LO571" => ["arrival_time" => "13:20", "origin" => "WAW"],
            "LO573" => ["arrival_time" => "16:35", "origin" => "WAW"],
            "PC373" => ["arrival_time" => "15:55", "origin" => "SAW"],
            "LX1412" => ["arrival_time" => "08:35", "origin" => "ZRH"],
            "LX1416" => ["arrival_time" => "14:00", "origin" => "ZRH"],
            "LX1418" => ["arrival_time" => "19:10", "origin" => "ZRH"],
            "LH1410" => ["arrival_time" => "13:10", "origin" => "FRA"],
            "LH1412" => ["arrival_time" => "15:45", "origin" => "FRA"],
            "LH1414" => ["arrival_time" => "23:55", "origin" => "FRA"],
            "LH1734" => ["arrival_time" => "12:15", "origin" => "MUC"],
            "LH1736" => ["arrival_time" => "16:25", "origin" => "MUC"],
            "LH1738" => ["arrival_time" => "23:35", "origin" => "MUC"],
            "LH6446S" => ["arrival_time" => "11:00", "origin" => "VIE"],
            "LH6448S" => ["arrival_time" => "11:00", "origin" => "VIE"],
            "LH6448A" => ["arrival_time" => "11:00", "origin" => "VIE"],
            "OS725" => ["arrival_time" => "23:30", "origin" => "VIE"],
            "OS739" => ["arrival_time" => "23:35", "origin" => "VIE"],
            "HU7969" => ["arrival_time" => "08:00", "origin" => "PEK"],
            "OSTALO" => ["arrival_time" => "00:00", "origin" => "000"],
        ];
        return view('pages.flight-import', compact('today', 'flightsData'));
    }
    public function salaries()
    {
        $year = now()->year;
        return view('pages.salaries', compact('year'));
    }
    public function schedule()
    {
        return view('pages.schedule');
    }
}