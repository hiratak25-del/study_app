<?php

namespace App\Http\Controllers;

use App\Models\StudyRecord;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        // URLから年月を取得（指定がなければ今月）
        $currentMonth = Carbon::parse(
            $request->query('month', now()->format('Y-m'))
        );

        // 表示する月の初日と最終日
        $startOfMonth = $currentMonth->copy()->startOfMonth();
        $endOfMonth = $currentMonth->copy()->endOfMonth();

        // 該当月の日付を配列に格納
        $dates = [];

        $date = $startOfMonth->copy();

        while ($date <= $endOfMonth) {
            $dates[] = $date->copy();

            $date->addDay();
        }

        // 該当月の学習記録を取得
        $studyRecords = StudyRecord::where('user_id', Auth::id())
            ->whereBetween('study_date', [
                $startOfMonth->format('Y-m-d'),
                $endOfMonth->format('Y-m-d')
            ])
            ->get();

        return view('calendar', compact(
            'studyRecords',
            'startOfMonth',
            'endOfMonth',
            'dates'
        ));
    }
}
