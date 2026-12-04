@extends('layouts.app')

@section('content')
    <div class="container">

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
            <div>
            @section('title', 'المرضى')
            <p style="color:var(--muted)">إدارة المرضى المسجلين بالعيادة</p>
        </div>

        <a href="{{ route('patients.create') }}" class="btn">
            + إضافة مريض
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="err" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <div style="margin-bottom:20px">
            <input type="text" id="search" class="input" placeholder="بحث بالاسم أو رقم الهاتف..."
                value="{{ request('search') }}">
        </div>

        <div class="table-responsive">

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الهاتف</th>
                        <th>النوع</th>
                        <th>السن</th>
                        <th>العنوان</th>
                        <th width="120">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($patients as $patient)
                        <tr>
                            <td>{{ $patient->id }}</td>

                            <td>{{ $patient->name }}</td>

                            <td>{{ $patient->phone }}</td>

                            <td>
                                {{ $patient->gender == 'male' ? 'ذكر' : 'أنثى' }}
                            </td>

                            <td>
                                {{ $patient->age ?? '-' }}
                            </td>

                            <td>
                                {{ $patient->address }}
                            </td>

                            <td>

                                <a href="{{ route('patients.edit', $patient) }}" title="تعديل">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('patients.destroy', $patient) }}" method="POST"
                                    style="display:inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" title="حذف" onclick="return confirm('حذف المريض؟')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" style="text-align:center">
                                لا يوجد مرضى
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

        <div style="margin-top:20px">
            {{ $patients->links() }}
        </div>

    </div>

</div>

<script>
    let debounce;

    document.getElementById('search').addEventListener('input', function() {

        clearTimeout(debounce);

        debounce = setTimeout(() => {

            let url = new URL(window.location.href);

            if (this.value.trim() !== '') {
                url.searchParams.set('search', this.value);
            } else {
                url.searchParams.delete('search');
            }

            window.location.href = url.toString();

        }, 1000);

    });
</script>
@endsection
