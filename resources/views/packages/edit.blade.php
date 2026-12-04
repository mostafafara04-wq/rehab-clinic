@extends('layouts.app')

@section('title', 'تعديل الباقة')

@section('content')

<div class="container">

    <h2 style="margin-bottom:20px">
        تعديل الباقة
    </h2>

    <div class="card">

        <form
            method="POST"
            action="{{ route('packages.update', $package) }}"
        >

            @csrf
            @method('PUT')

            <label>اسم الباقة</label>

            <input
                type="text"
                name="name"
                class="input"
                value="{{ old('name', $package->name) }}"
                required
            >

            @error('name')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>سعر الباقة</label>

            <input
                type="number"
                step="0.01"
                min="0"
                name="price"
                class="input"
                value="{{ old('price', $package->price) }}"
                required
            >

            @error('price')
                <div class="err">{{ $message }}</div>
            @enderror

            <label>ملاحظات</label>

            <textarea
                name="notes"
                rows="4"
                class="input"
            >{{ old('notes', $package->notes) }}</textarea>

            <hr style="margin:30px 0">

            <div style="display:flex;justify-content:space-between;align-items:center">

                <h3 style="margin:0">
                    الجلسات الموجودة في الباقة
                </h3>

                <button
                    type="button"
                    class="btn"
                    id="add-session"
                >
                    + إضافة جلسة
                </button>

            </div>

            <div
                id="sessions-container"
                style="margin-top:20px"
            >

                @foreach($package->sessionTypes as $index => $sessionType)

                    <div
                        class="session-row"
                        style="
                            display:flex;
                            gap:10px;
                            margin-bottom:10px;
                            align-items:center;
                        "
                    >

                        <div style="flex:3">

                            <select
                                name="sessions[{{ $index }}][session_type_id]"
                                class="input session-select"
                            >
                                <option
                                    value="{{ $sessionType->id }}"
                                    selected
                                >
                                    {{ $sessionType->name }}
                                </option>
                            </select>

                        </div>

                        <div style="flex:1">

                            <input
                                type="number"
                                min="1"
                                class="input"
                                name="sessions[{{ $index }}][quantity]"
                                value="{{ $sessionType->pivot->quantity }}"
                            >

                        </div>

                        <div>

                            <button
                                type="button"
                                class="btn remove-session"
                                style="background:#dc2626"
                            >
                                حذف
                            </button>

                        </div>

                    </div>

                @endforeach

            </div>

            <button
                type="submit"
                class="btn"
                style="margin-top:20px"
            >
                حفظ التعديلات
            </button>

        </form>

    </div>

</div>

<template id="session-template">

    <div
        class="session-row"
        style="
            display:flex;
            gap:10px;
            margin-bottom:10px;
            align-items:center;
        "
    >

        <div style="flex:3">

            <select
                name="sessions[INDEX][session_type_id]"
                class="input session-select"
            >
                <option value="">
                    اختر الجلسة
                </option>
            </select>

        </div>

        <div style="flex:1">

            <input
                type="number"
                min="1"
                value="1"
                class="input"
                name="sessions[INDEX][quantity]"
            >

        </div>

        <div>

            <button
                type="button"
                class="btn remove-session"
                style="background:#dc2626"
            >
                حذف
            </button>

        </div>

    </div>

</template>

<script>

let sessionIndex =
{{ $package->sessionTypes->count() }};

document
.getElementById('add-session')
.addEventListener('click', function () {

    let template =
        document
            .getElementById('session-template')
            .innerHTML;

    template =
        template.replaceAll(
            'INDEX',
            sessionIndex
        );

    document
        .getElementById('sessions-container')
        .insertAdjacentHTML(
            'beforeend',
            template
        );

    sessionIndex++;

    // هنا إعادة تهيئة Select2 أو TomSelect

});

document.addEventListener(
    'click',
    function(event){

        if(
            event.target.classList.contains(
                'remove-session'
            )
        ){

            event.target
                .closest('.session-row')
                .remove();

        }

    }
);

</script>

@endsection
