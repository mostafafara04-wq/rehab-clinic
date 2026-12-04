@extends('layouts.app')

@section('title', 'تعديل الموعد')

@section('content')
    <div class="container">

        <form action="{{ route('appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <h3 style="margin-bottom:20px;">تعديل بيانات الموعد</h3>

                <div class="form-grid">
                    <div>
                        <label for="patient_id">المريض</label>
                        <select name="patient_id" id="patient_id" class="input" required>
                            <option value="{{ $appointment->patient_id }}" selected>
                                {{ $appointment->patient->name ?? '' }}
                                - {{ $appointment->patient->phone ?? '' }}
                            </option>
                        </select>

                        @error('patient_id')
                            <div class="err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>تاريخ الموعد</label>
                        <input type="date" name="appointment_date" class="input"
                            value="{{ old('appointment_date', $appointment->appointment_date?->format('Y-m-d')) }}"
                            required>
                        @error('appointment_date')
                            <div class="err">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label>وقت البداية</label>
                        <input type="time" name="start_time" class="input"
                            value="{{ old('start_time', \Carbon\Carbon::parse($appointment->start_time)->format('H:i')) }}"
                            required>
                        @error('start_time')
                            <div class="err">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:20px;">
                    <h3 style="margin:0;">جلسات الموعد</h3>
                    <button type="button" class="btn pri" id="add-session">+ إضافة جلسة</button>
                </div>

                <div id="sessions-container"></div>

                @error('sessions')
                    <div class="err">{{ $message }}</div>
                @enderror
            </div>

            <div class="card">
                <h3 style="margin-bottom:20px;">البيانات المالية والملاحظات</h3>

                <div class="form-grid">
                    <div>
                        <label>الخصم على الجلسات الفردية</label>
                        <input type="number" name="discount" id="discount" class="input" min="0" step="0.01"
                            value="{{ old('discount', $appointment->discount ?? 0) }}">

                        @error('discount')
                            <div class="err">{{ $message }}</div>
                        @enderror

                        <small style="color:var(--muted);">
                            الخصم يطبق على الجلسات الفردية فقط.
                        </small>

                        <div id="discount-warning" class="err" style="display:none;margin-top:8px;">
                            الخصم لا يمكن أن يتجاوز إجمالي الجلسات الفردية.
                        </div>
                    </div>

                    <div>
                        <label>ملاحظات</label>
                        <textarea name="notes" class="input" rows="3">{{ old('notes', $appointment->notes) }}</textarea>
                        @error('notes')
                            <div class="err">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="margin-top:25px;padding:20px;border:1px solid var(--border,#e5e7eb);border-radius:10px;">
                    <h4 style="margin:0 0 18px;">ملخص الحساب</h4>

                    <div style="display:flex;justify-content:space-between;gap:15px;margin-bottom:12px;">
                        <span style="color:var(--muted);">إجمالي الجلسات الفردية</span>
                        <strong id="individual-total">0.00</strong>
                    </div>

                    <div style="display:flex;justify-content:space-between;gap:15px;margin-bottom:12px;">
                        <span style="color:var(--muted);">الخصم</span>
                        <strong id="discount-total" style="color:#dc2626;">0.00</strong>
                    </div>

                    <hr style="border-color:var(--border,#e5e7eb);margin:15px 0;">

                    <div style="display:flex;justify-content:space-between;gap:15px;">
                        <strong>الإجمالي النهائي</strong>
                        <strong id="final-total" style="font-size:22px;color:#16a34a;">0.00</strong>
                    </div>

                    <small style="display:block;color:var(--muted);margin-top:12px;">
                        جلسات الاشتراكات لا تدخل في حساب هذا الإجمالي.
                    </small>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:20px;">
                <button type="submit" class="btn pri">حفظ التعديلات</button>
                <a href="{{ route('appointments.show', $appointment) }}" class="btn">إلغاء</a>
            </div>
        </form>
    </div>

    <template id="session-template">
        <div class="card session-item" style="margin-bottom:15px;">

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                <h4 class="session-title" style="margin:0;">جلسة جديدة</h4>
                <button type="button" class="action-icon remove-session" title="حذف الجلسة"
                    style="border:0;background:none;color:#dc2626;cursor:pointer;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

            <div class="form-grid">
                <div>
                    <label>مصدر الجلسة</label>
                    <select class="input source-select" required>
                        <option value="individual">جلسة فردية</option>
                        <option value="subscription">من اشتراك</option>
                    </select>
                </div>

                <div class="subscription-field" style="display:none;">
                    <label>الاشتراك</label>
                    <select class="input subscription-select">
                        <option value="">اختر الاشتراك</option>
                        @foreach ($subscriptions as $subscription)
                            <option value="{{ $subscription->id }}" data-patient="{{ $subscription->patient_id }}"
                                data-session-types="{{ $subscription->sessionTypes->pluck('id')->values()->toJson() }}">
                                {{ $subscription->patient->name ?? '' }}
                                - {{ $subscription->package->name ?? 'اشتراك' }}
                                - #{{ $subscription->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>نوع الجلسة</label>
                    <select class="input session-type-select" required>
                        <option value="">اختر نوع الجلسة</option>
                        @foreach ($sessionTypes as $type)
                            <option value="{{ $type->id }}" data-duration="{{ $type->duration }}"
                                data-category="{{ $type->category }}" data-price="{{ $type->price }}">
                                {{ $type->name }} ({{ $type->duration }} دقيقة)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>الأخصائيون</label>
                    <select class="input therapist-select" multiple required>
                        @foreach ($therapists as $therapist)
                            <option value="{{ $therapist->id }}">{{ $therapist->name }}</option>
                        @endforeach
                    </select>

                    <small style="color:var(--muted);">
                        اختر الأخصائيين، ثم رتّبهم حسب أولوية العمل.
                        أول أخصائي في القائمة يبدأ الجلسة.
                    </small>

                    <div class="therapist-order-list" style="margin-top:12px;display:flex;flex-direction:column;gap:8px;">
                    </div>
                </div>
            </div>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const container = document.getElementById('sessions-container');
            const template = document.getElementById('session-template');
            const addButton = document.getElementById('add-session');
            const patientSelect = document.getElementById('patient_id');
            const discountInput = document.getElementById('discount');

            const individualTotalElement = document.getElementById('individual-total');
            const discountTotalElement = document.getElementById('discount-total');
            const finalTotalElement = document.getElementById('final-total');
            const discountWarning = document.getElementById('discount-warning');

            let sessionIndex = 0;

            const sessionTypesMap = new Map();
            const subscriptionOptionsMap = new Map();

            const existingSessions = @json($existingSessions);

            function formatMoney(value) {
                return Number(value).toFixed(2);
            }

            function updateTotals() {
                let individualTotal = 0;

                container.querySelectorAll('.session-item').forEach(card => {
                    const sourceSelect = card.querySelector('.source-select');
                    const sessionTypeSelect = card.querySelector('.session-type-select');

                    if (sourceSelect.value !== 'individual') return;

                    const selectedOption = sessionTypeSelect.selectedOptions[0];

                    if (!selectedOption || !selectedOption.value) return;

                    individualTotal += Number(selectedOption.dataset.price || 0);
                });

                const discount = Math.max(0, Number(discountInput.value) || 0);
                const finalTotal = Math.max(0, individualTotal - discount);

                individualTotalElement.textContent = formatMoney(individualTotal);
                discountTotalElement.textContent = formatMoney(discount);
                finalTotalElement.textContent = formatMoney(finalTotal);

                discountWarning.style.display =
                    discount > individualTotal ? 'block' : 'none';
            }

            $('#patient_id').select2({
                placeholder: 'ابحث عن المريض',
                allowClear: true,
                minimumInputLength: 2,
                dir: 'rtl',
                width: '100%',
                ajax: {
                    url: '/api/patients/search',
                    dataType: 'json',
                    delay: 300,
                    data: params => ({
                        search: params.term
                    }),
                    processResults: function(data) {
                        return {
                            results: data.map(patient => ({
                                id: patient.id,
                                text: patient.name + ' - ' + (patient.phone || 'بدون رقم')
                            }))
                        };
                    },
                    cache: true
                }
            });

            function initializeSelect2(element) {
                $(element).select2({
                    width: '100%',
                    dir: 'rtl',
                    placeholder: 'اختر',
                    allowClear: true
                });
            }

            function filterSubscriptions(card) {
                const subscriptionSelect = card.querySelector('.subscription-select');
                const allOptions = subscriptionOptionsMap.get(card) || [];
                const patientId = patientSelect.value;
                const currentValue = subscriptionSelect.value;

                subscriptionSelect.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'اختر الاشتراك';
                subscriptionSelect.appendChild(placeholder);

                allOptions.forEach(option => {
                    if (patientId && option.dataset.patient === patientId) {
                        subscriptionSelect.appendChild(option.cloneNode(true));
                    }
                });

                const stillExists = Array.from(subscriptionSelect.options)
                    .some(option => option.value === currentValue);

                subscriptionSelect.value = stillExists ? currentValue : '';
                $(subscriptionSelect).trigger('change.select2');
            }

            function filterSessionTypes(card) {
                const sourceSelect = card.querySelector('.source-select');
                const subscriptionSelect = card.querySelector('.subscription-select');
                const sessionTypeSelect = card.querySelector('.session-type-select');

                const allOptions = sessionTypesMap.get(card) || [];
                const isSubscription = sourceSelect.value === 'subscription';

                let allowedTypes = [];

                if (isSubscription && subscriptionSelect.value) {
                    const selectedOption = subscriptionSelect.selectedOptions[0];

                    try {
                        allowedTypes = JSON.parse(
                            selectedOption.dataset.sessionTypes || '[]'
                        ).map(Number);
                    } catch (error) {
                        console.error('خطأ في قراءة أنواع الجلسات:', error);
                    }
                }

                const currentValue = sessionTypeSelect.value;

                sessionTypeSelect.innerHTML = '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'اختر نوع الجلسة';
                sessionTypeSelect.appendChild(placeholder);

                allOptions.forEach(option => {
                    const typeId = Number(option.value);

                    if (
                        !isSubscription ||
                        (subscriptionSelect.value && allowedTypes.includes(typeId))
                    ) {
                        sessionTypeSelect.appendChild(option.cloneNode(true));
                    }
                });

                const stillExists = Array.from(sessionTypeSelect.options)
                    .some(option => option.value === currentValue);

                sessionTypeSelect.value = stillExists ? currentValue : '';
                $(sessionTypeSelect).trigger('change.select2');

                checkRecoveryTherapists(card);
                updateTotals();
            }

            function renderTherapistOrder(card, orderedTherapistIds, currentIndex) {
                const therapistSelect = card.querySelector('.therapist-select');
                const orderList = card.querySelector('.therapist-order-list');

                orderList.innerHTML = '';

                orderedTherapistIds.forEach((id, index) => {
                    const option = Array.from(therapistSelect.options)
                        .find(item => item.value === String(id));

                    if (!option) return;

                    const row = document.createElement('div');
                    row.style.cssText = `
                display:flex;
                align-items:center;
                justify-content:space-between;
                gap:10px;
                padding:10px;
                border:1px solid var(--border,#e5e7eb);
                border-radius:8px;
            `;

                    const name = document.createElement('span');
                    name.textContent = `${index + 1}. ${option.textContent.trim()}`;

                    const controls = document.createElement('div');
                    controls.style.cssText = 'display:flex;gap:5px;';

                    const up = document.createElement('button');
                    up.type = 'button';
                    up.textContent = '↑';
                    up.className = 'btn';
                    up.disabled = index === 0;

                    const down = document.createElement('button');
                    down.type = 'button';
                    down.textContent = '↓';
                    down.className = 'btn';
                    down.disabled = index === orderedTherapistIds.length - 1;

                    up.addEventListener('click', function() {
                        [orderedTherapistIds[index - 1], orderedTherapistIds[index]] = [
                            orderedTherapistIds[index], orderedTherapistIds[index - 1]
                        ];

                        renderTherapistOrder(card, orderedTherapistIds, currentIndex);
                    });

                    down.addEventListener('click', function() {
                        [orderedTherapistIds[index + 1], orderedTherapistIds[index]] = [
                            orderedTherapistIds[index], orderedTherapistIds[index + 1]
                        ];

                        renderTherapistOrder(card, orderedTherapistIds, currentIndex);
                    });

                    controls.append(up, down);
                    row.append(name, controls);
                    orderList.appendChild(row);

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = `sessions[${currentIndex}][therapist_ids][]`;
                    hidden.value = id;

                    orderList.appendChild(hidden);
                });
            }

            function checkRecoveryTherapists(card, orderedTherapistIds) {
                const sessionTypeSelect = card.querySelector('.session-type-select');
                const therapistSelect = card.querySelector('.therapist-select');
                const selected = sessionTypeSelect.selectedOptions[0];

                if (
                    selected &&
                    selected.dataset.category === 'recovery' &&
                    therapistSelect.selectedOptions.length > 1
                ) {
                    alert('جلسة الريكفري يجب أن يكون لها أخصائي واحد فقط.');

                    Array.from(therapistSelect.options).forEach(option => {
                        option.selected = false;
                    });

                    if (orderedTherapistIds) {
                        orderedTherapistIds.length = 0;
                        renderTherapistOrder(
                            card,
                            orderedTherapistIds,
                            Number(card.dataset.sessionIndex)
                        );
                    }

                    $(therapistSelect).trigger('change.select2');
                }
            }

            function addSession(data = null) {
                const fragment = template.content.cloneNode(true);
                const card = fragment.querySelector('.session-item');

                const sourceSelect = card.querySelector('.source-select');
                const subscriptionField = card.querySelector('.subscription-field');
                const subscriptionSelect = card.querySelector('.subscription-select');
                const sessionTypeSelect = card.querySelector('.session-type-select');
                const therapistSelect = card.querySelector('.therapist-select');

                const currentIndex = sessionIndex;
                card.dataset.sessionIndex = currentIndex;

                const orderedTherapistIds = [];

                sessionTypesMap.set(
                    card,
                    Array.from(sessionTypeSelect.options).slice(1)
                    .map(option => option.cloneNode(true))
                );

                subscriptionOptionsMap.set(
                    card,
                    Array.from(subscriptionSelect.options).slice(1)
                    .map(option => option.cloneNode(true))
                );

                card.querySelector('.session-title').textContent =
                    'الجلسة ' + (currentIndex + 1);

                sessionTypeSelect.name = `sessions[${currentIndex}][session_type_id]`;
                subscriptionSelect.name = `sessions[${currentIndex}][subscription_id]`;

                $(sourceSelect).on('change', function() {
                    const isSubscription = this.value === 'subscription';

                    subscriptionField.style.display = isSubscription ? 'block' : 'none';
                    subscriptionSelect.required = isSubscription;

                    if (!isSubscription) {
                        $(subscriptionSelect).val('').trigger('change');
                    }

                    filterSessionTypes(card);
                    updateTotals();
                });

                $(subscriptionSelect).on('change', function() {
                    if (this.value) {
                        const selected = this.selectedOptions[0];

                        if (selected.dataset.patient !== patientSelect.value) {
                            alert('الاشتراك المحدد لا يخص المريض المختار.');
                            $(this).val('').trigger('change');
                            return;
                        }
                    }

                    filterSessionTypes(card);
                });

                $(sessionTypeSelect).on('change', function() {
                    checkRecoveryTherapists(card, orderedTherapistIds);
                    updateTotals();
                });

                $(therapistSelect).on('select2:select', function(e) {
                    const id = String(e.params.data.id);

                    if (!orderedTherapistIds.includes(id)) {
                        orderedTherapistIds.push(id);
                    }

                    checkRecoveryTherapists(card, orderedTherapistIds);

                    renderTherapistOrder(card, orderedTherapistIds, currentIndex);
                });

                $(therapistSelect).on('select2:unselect', function(e) {
                    const id = String(e.params.data.id);
                    const index = orderedTherapistIds.indexOf(id);

                    if (index !== -1) {
                        orderedTherapistIds.splice(index, 1);
                    }

                    renderTherapistOrder(card, orderedTherapistIds, currentIndex);
                });

                card.querySelector('.remove-session').addEventListener('click', function() {
                    $(card).find('.select2-hidden-accessible').each(function() {
                        $(this).select2('destroy');
                    });

                    sessionTypesMap.delete(card);
                    subscriptionOptionsMap.delete(card);

                    card.remove();
                    updateSessionTitles();
                    updateTotals();
                });

                container.appendChild(card);

                initializeSelect2(sessionTypeSelect);
                initializeSelect2(subscriptionSelect);
                initializeSelect2(therapistSelect);

                filterSubscriptions(card);

                if (data) {
                    sourceSelect.value = data.source;

                    subscriptionField.style.display =
                        data.source === 'subscription' ? 'block' : 'none';

                    subscriptionSelect.required = data.source === 'subscription';

                    if (data.subscription_id) {
                        subscriptionSelect.value = String(data.subscription_id);
                        $(subscriptionSelect).trigger('change.select2');
                    }

                    filterSessionTypes(card);

                    sessionTypeSelect.value = String(data.session_type_id);
                    $(sessionTypeSelect).trigger('change.select2');

                    const therapistIds = (data.therapist_ids || []).map(String);

                    orderedTherapistIds.push(...therapistIds);

                    Array.from(therapistSelect.options).forEach(option => {
                        option.selected = therapistIds.includes(option.value);
                    });

                    $(therapistSelect).trigger('change.select2');

                    renderTherapistOrder(card, orderedTherapistIds, currentIndex);
                } else {
                    filterSessionTypes(card);
                }

                sessionIndex++;
                updateTotals();
            }

            function updateSessionTitles() {
                container.querySelectorAll('.session-item').forEach((card, index) => {
                    card.querySelector('.session-title').textContent =
                        'الجلسة ' + (index + 1);
                });
            }

            addButton.addEventListener('click', function() {
                addSession();
            });

            $('#patient_id').on('change', function() {
                container.querySelectorAll('.session-item').forEach(card => {
                    filterSubscriptions(card);
                    filterSessionTypes(card);
                });
            });

            discountInput.addEventListener('input', updateTotals);

            if (existingSessions.length) {
                existingSessions.forEach(session => addSession(session));
            } else {
                addSession();
            }

            updateTotals();
        });
    </script>
@endsection
