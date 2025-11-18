<x-layout>
    <x-slot:title>Edit Student Data</x-slot>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="{{ route('students.update', $student->id) }}" method="POST">
                @csrf
                <div class="card">
                    <div class="card-header">
                        Edit Student Data
                    </div>
                    <div class="card-body">

                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control  @error('name')  is-invalid @enderror"
                                maxlength="25" minlength="3" value="{{ $student->name }}" name="name" id="name"
                                placeholder="Enter the name">
                            <span class="text-danger">
                                @error('name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                            <input type="number" class="form-control   @error('age')  is-invalid @enderror"
                                name="age" value="{{ $student->age }}" id="age" placeholder="Enter the age">
                            <span class="text-danger">
                                @error('age')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        <div class="mb-3">
                            <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                            <select name="city" id="city"
                                class="form-control   @error('city')  is-invalid @enderror">
                                <option value="Lebsackstad" {{ $student->city == 'Lebsackstad' ? 'selected' : '' }}>
                                    Lebsackstad
                                </option>
                                <option value="Wuckertberg" {{ $student->city == 'Wuckertberg' ? 'selected' : '' }}>
                                    Wuckertberg
                                </option>
                                <option value="Lake Gennaroside"
                                    {{ $student->city == 'Lake Gennaroside' ? 'selected' : '' }}>Lake
                                    Gennaroside</option>
                                <option value="Howellborough"
                                    {{ $student->city == 'Howellborough' ? 'selected' : '' }}>
                                    Howellborough</option>
                            </select>
                            <span class="text-danger">
                                @error('city')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </span>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-sm btn-info" type="submit">Submit</button>
                        </div>


                    </div>
                </div>


            </form>
        </div>
    </div>

</x-layout>
