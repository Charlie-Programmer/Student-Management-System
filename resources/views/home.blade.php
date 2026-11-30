<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Management</title>

@vite(['resources/css/home.css', 'resources/js/app.js'])
</head>

<body>

<main class="card home-page">

    <div class="top">
        <div>
            <h1>HOME</h1>
            <p>Welcome, {{ Auth::user()->name }}!</p>
        </div>

        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Log out</button>
        </form>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert ok">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="alert err">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <h2 class="form-title">
        {{ $editingStudent ? 'Edit Record #' . $editingStudent->id : 'Add New Record' }}
    </h2>

    <form
        class="student-form"
        method="POST"
        action="{{ $editingStudent
            ? route('students.update', $editingStudent->id)
            : route('students.store') }}"
    >
        @csrf

        @if($editingStudent)
            @method('PUT')
        @endif

        <div class="grid">

            <label>
                First name
                <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name', $editingStudent->first_name ?? '') }}"
                    maxlength="50"
                    required
                >
            </label>

            <label>
                Last name
                <input
                    type="text"
                    name="last_name"
                    value="{{ old('last_name', $editingStudent->last_name ?? '') }}"
                    maxlength="50"
                    required
                >
            </label>

            <label>
                Middle initial
                <input
                    type="text"
                    name="middle_initial"
                    value="{{ old('middle_initial', $editingStudent->middle_initial ?? '') }}"
                    maxlength="1"
                >
            </label>

            <label>
                Email
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $editingStudent->email ?? '') }}"
                    maxlength="100"
                    required
                >
            </label>

            <label>
                Gender
                <select name="gender" required>
                    <option value="">-- Select --</option>

                    @foreach(['Male', 'Female', 'Other'] as $gender)
                        <option
                            value="{{ $gender }}"
                            {{ old('gender', $editingStudent->gender ?? '') === $gender ? 'selected' : '' }}
                        >
                            {{ $gender }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Birth date
                <input
                    type="date"
                    name="birth_date"
                    value="{{ old('birth_date', isset($editingStudent) ? $editingStudent->birth_date : '') }}"
                    max="{{ date('Y-m-d') }}"
                    required
                >
            </label>

            <label>
                Course
                <input
                    type="text"
                    name="course"
                    value="{{ old('course', $editingStudent->course ?? '') }}"
                    maxlength="100"
                    required
                >
            </label>

        </div>

        <button type="submit">
            {{ $editingStudent ? 'Update' : 'Add' }}
        </button>

        @if($editingStudent)
            <a class="cancel-link" href="{{ route('dashboard') }}">Cancel</a>
        @endif

    </form>

    <h2 class="records-title">Records</h2>

    <div class="table-wrap">
        <table class="records-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>Middle initial</th>
                    <th>Email</th>
                    <th>Gender</th>
                    <th>Birth date</th>
                    <th>Course</th>
                    <th>Created at</th>
                    <th>Updated at</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->first_name }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->middle_initial }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->gender }}</td>
                        <td>{{ $student->birth_date }}</td>
                        <td>{{ $student->course }}</td>
                        <td>{{ $student->created_at }}</td>
                        <td>{{ $student->updated_at }}</td>

                        <td>
                            <div class="actions">
                                <a class="edit-link" href="{{ route('dashboard', ['edit' => $student->id]) }}">
                                    Edit
                                </a>

                                <form
                                    class="delete-form"
                                    method="POST"
                                    action="{{ route('students.destroy', $student->id) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="11" class="empty">No records yet.</td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</main>

</body>
</html>