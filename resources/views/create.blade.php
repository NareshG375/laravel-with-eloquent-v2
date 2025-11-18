<x-layout>
    <x-slot:title>Add New Student</x-slot>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('students.store') }}" method="POST">
                 @csrf
            <div class="card">
                <div class="card-header">
                    Add New Student
                </div>
                <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control  @error('name')  is-invalid @enderror"
                                maxlength="25" minlength="3" value="{{ old('name') }}" name="name" id="name"
                                placeholder="Enter the name">
                            <span class="text-danger">
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control   @error('email')  is-invalid @enderror"
                                name="email" value="{{ old('email') }}" id="email"
                                placeholder="name@example.com">
                            <span class="text-danger">
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                            <input type="number" class="form-control   @error('age')  is-invalid @enderror"
                                name="age" value="{{ old('age') }}" id="age" placeholder="Enter the age">
                            <span class="text-danger">
                                @error('age')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        <div class="mb-3">
                            <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                            <select name="city" id="city"
                                class="form-control   @error('city')  is-invalid @enderror"">
                                <option value="Lebsackstad" selected>Lebsackstad </option>
                                <option value="Wuckertberg">Wuckertberg</option>
                                <option value="Lake Gennaroside">Lake Gennaroside</option>
                                <option value="Howellborough">Howellborough</option>
                            </select>
                            <span class="text-danger">
                                @error('city')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                       
                  
                    <button class="btn btn-sm btn-info" type="submit">Submit</button>
                </div>
            </div>
              </form>
        </div>
    </div>
</x-layout>
