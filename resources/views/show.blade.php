<x-layout>
    <x-slot:title>Studetn Detail</x-slot>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4 class="mb-3">Student Detail</h4>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>City</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->age }}</td>
                        <td>{{ $student->city }}</td>
                    </tr>
                </tbody>
            </table>
            <a href={{ route('students.index') }} class="btn btn-sm btn-primary">Back</a>
        </div>
    </div>
</x-layout>
