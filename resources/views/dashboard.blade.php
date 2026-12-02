@extends('layouts.app')
<div class="index">
@section('content')

    <div class="max-full mb-10 bg-white/80">
        <h1 class="text-center text-gray-600 text-xl pt-4">学習記録ダッシュボード</h1>

        <div class="rounded-xl p-6 shadow">
            <h2 class="text-sm font-medium text-gray-500 text-center">
                今月の学習時間
            </h2>

            <p class="mt-2 text-3xl font-bold text-black text-center">
                {{ $hours }}時間{{ $minutes }}分
            </p>
        </div>
    </div>

    <div class="w-1/2 mx-auto mb-12 bg-white/80 rounded-xl p-5">
        <h2 class="text-blue-500 text-xl font-bold mb-1">連続学習日数</h2>

        <p class="mb-5 ml-5">
            {{ $streak }}日
        </p>

        @if ($achievementMessage)
            <p class="bg-blue-200/80 mb-5 inline-block p-2 rounded-xl">
                {{ $achievementMessage }}
            </p>
        @endif

        <h2 class="text-blue-500 text-xl font-bold mt-4 mb-1">今週の目標</h2>

        <p class="ml-5">
            {{ $weeklyGoal }}日
        </p>

        <p class="text-blue-500 text-xl font-bold mt-4 mb-1">
            今週の学習日数
        <p class="ml-5">
            {{ $weeklyStudyDays }}日
        </p>
        </p>

        <p class="text-blue-500 text-xl font-bold mt-4 mb-1">
            今週の目標達成率
        <p class="ml-5">
            {{ $weeklyRate }}%
        </p>
        </p>

        <h2 class="text-blue-500 text-xl font-bold mt-4 mb-1">最近の学習記録</h2>

        @foreach ($recentStudyRecords as $studyRecord)
            <div>
                <p class="pb-2 ml-5">
                    {{ $studyRecord->study_date }}
                    {{ $studyRecord->category }}
                    {{ $studyRecord->minutes }}分
                </p>
            </div>
        @endforeach
    </div>

    <div class="flex gap-5 justify-center w-1/2 mx-auto">
        <a class="w-48 bg-blue-400 h-15 py-4 px-4 rounded-full text-white text-center block tracking-tight"
            href="{{ route('study-records.index') }}">
            学習記録一覧へ
        </a>

        <a class="w-48 bg-green-400 h-15 py-4 px-4 rounded-full text-white text-center block mb-10 tracking-tighter"
            href="{{ route('calendar') }}">カレンダーを見る</a>
    </div>
</div>
@endsection