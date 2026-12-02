@extends('layouts.app')
<div class="index">
    @section('content')

    <div class="max-w-6xl mx-auto px-4 py-8">

       
<div class="flex justify-center items-center gap-6 mb-8">

    {{-- 前月へ --}}
    <a href="{{ route('calendar', [
        'month' => $startOfMonth->copy()->subMonth()->format('Y-m')
    ]) }}"
        class="p-2 rounded-xl bg-white/80 text-black hover:bg-gray-400 transition">

        <svg xmlns="http://www.w3.org/2000/svg"
            width="24" height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round">
            <path d="m15 18-6-6 6-6" />
        </svg>
    </a>

    {{-- 年月表示 --}}
    <h1 class="text-3xl font-bold text-center bg-white/80 px-3 py-2 rounded-xl">
        {{ $startOfMonth->format('Y年n月') }}
    </h1>

    {{-- 翌月へ --}}
    <a href="{{ route('calendar', [
        'month' => $startOfMonth->copy()->addMonth()->format('Y-m')
    ]) }}"
        class="p-2 rounded-xl bg-white/80 text-black hover:bg-gray-400 transition">

        <svg xmlns="http://www.w3.org/2000/svg"
            width="24" height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
        </svg>
    </a>

</div>


        <div class="grid grid-cols-7 border-l border-t bg-white/80">

            <div class="border-r border-b p-3 text-center font-bold">
                日
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                月
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                火
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                水
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                木
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                金
            </div>

            <div class="border-r border-b p-3 text-center font-bold">
                土
            </div>

        </div>
        <div class="grid grid-cols-7 border-l">
            @for ($i = 0; $i < $startOfMonth->dayOfWeek; $i++)
                <div class="min-h-32 border-r border-b bg-gray-50"></div>
                @endfor

                @foreach ($dates as $date)

                @php
                $dailyRecords = $studyRecords->filter(function ($studyRecord) use ($date) {
                return $studyRecord->study_date == $date->format('Y-m-d');
                });
                $categories = $dailyRecords->groupBy('category');
                @endphp

                <div class="min-h-32 border-r border-b p-2
                            @if ($dailyRecords->count() > 0)
                                bg-blue-50
                            @else
                                bg-white
                            @endif
                        ">

                    <div class="min-h-auto p-2">
                        {{ $date->day }}
                    </div>

                    @foreach ($categories as $category => $records)

                    <p class="text-sm mb-1">
                        <span class="font-semibold"> {{ $category }}</span>
                        {{ $records->sum('minutes') }}分
                    </p>
                    @endforeach
                    @if ($dailyRecords->count() > 0)
                    <p class="mt-3 pt-2 border-t font-bold text-sm">
                        合計：{{ $dailyRecords->sum('minutes') }}分
                    </p>
                    @endif

                </div>
                @endforeach
        </div>
    </div>

    <a class="w-1/4 bg-blue-400 py-4 px-2 rounded-full text-white text-center block mb-10 justify-center mx-auto" href="{{ route('study-records.index') }}">学習記録一覧に戻る</a>
</div>
@endsection