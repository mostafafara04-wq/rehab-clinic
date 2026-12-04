@extends('layouts.app')

@section('title', 'إضافة باقة')

@section('content')

    <div class="container">

        <h2 style="margin-bottom:20px">
            إضافة باقة جديدة
        </h2>

        <div class="card">

            <form method="POST" action="{{ route('packages.store') }}">

                @csrf

                <label>اسم الباقة</label>

                <input type="text" name="name" class="input" value="{{ old('name') }}" required>

                @error('name')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>سعر الباقة</label>

                <input type="number" step="0.01" min="0" name="price" class="input"
                    value="{{ old('price') }}" required>

                @error('price')
                    <div class="err">{{ $message }}</div>
                @enderror

                <label>ملاحظات</label>

                <textarea name="notes" rows="4" class="input">{{ old('notes') }}</textarea>

                <hr style="margin:30px 0">

                <div style="display:flex;justify-content:space-between;align-items:center;">

                    <h3 style="margin:0">
                        الجلسات الموجودة في الباقة
                    </h3>

                    <button type="button" class="btn" id="add-session">
                        + إضافة جلسة
                    </button>

                </div>

                <div id="sessions-container" style="margin-top:20px">

                </div>

                <button type="submit" class="btn" style="margin-top:20px">
                    حفظ الباقة
                </button>

            </form>

        </div>

    </div>


    {{-- قالب إضافة جلسة --}}

    <template id="session-template">

        <div class="session-row"
            style="
                display:flex;
                gap:10px;
                margin-bottom:10px;
                align-items:center;
            ">

            <div style="flex:3">

                <select name="sessions[INDEX][session_type_id]" class="input session-select" required>

                    <option value=""></option>

                </select>

            </div>

            <div style="flex:1">

                <input type="number" min="1" value="1" class="input" name="sessions[INDEX][quantity]"
                    placeholder="العدد" required>

            </div>

            <div>

                <button type="button" class="btn remove-session" style="background:#dc2626">

                    حذف

                </button>

            </div>

        </div>

    </template>


    <script>
        let sessionIndex = 0;

        const sessionsContainer = document.getElementById('sessions-container');


        // إعداد Select2 والبحث عن أنواع الجلسات

        function initializeSessionSelect(select) {

            $(select).select2({

                placeholder: 'ابحث عن الجلسة',

                allowClear: true,

                width: '100%',

                dir: 'rtl',

                minimumInputLength: 1,

                ajax: {

                    url: '/api/session-types/search',

                    dataType: 'json',

                    delay: 300,

                    data: function(params) {

                        return {
                            search: params.term
                        };

                    },

                    processResults: function(data) {

                        return {

                            results: data.map(function(session) {

                                return {
                                    id: session.id,
                                    text: session.name
                                };

                            })

                        };

                    },

                    cache: true

                }

            });

        }


        // إضافة جلسة جديدة

        document.getElementById('add-session').addEventListener('click', function() {

            let template = document.getElementById('session-template').innerHTML;

            template = template.replaceAll('INDEX', sessionIndex);

            sessionsContainer.insertAdjacentHTML('beforeend', template);

            const row = sessionsContainer.lastElementChild;

            const select = row.querySelector('.session-select');

            initializeSessionSelect(select);

            sessionIndex++;

        });


        // حذف جلسة

        document.addEventListener('click', function(event) {

            if (event.target.classList.contains('remove-session')) {

                const row = event.target.closest('.session-row');

                const select = row.querySelector('.session-select');

                if ($(select).hasClass('select2-hidden-accessible')) {

                    $(select).select2('destroy');

                }

                row.remove();

            }

        });
    </script>

@endsection
