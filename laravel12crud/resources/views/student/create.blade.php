<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Student</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>
    <main class="student-page">
        <section class="form-card">
            <header class="form-header">
                <div>
                    <p class="eyebrow">Student Records</p>
                    <h1>New Student</h1>
                </div>
                <a class="back-link" href="{{ url('/students') }}">Back</a>
            </header>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter email" required>
                </div>

                <fieldset class="form-group">
                    <legend>Gender</legend>
                    <div class="radio-group">
                        <label class="radio-option" for="male">
                            <input id="male" type="radio" name="gender" value="male" @checked(old('gender') === 'male') required>
                            Male
                        </label>
                        <label class="radio-option" for="female">
                            <input id="female" type="radio" name="gender" value="female" @checked(old('gender') === 'female')>
                            Female
                        </label>
                    </div>
                </fieldset>

                <button class="submit-button" type="submit">Save Student</button>
            </form>
        </section>
    </main>
</body>
</html>