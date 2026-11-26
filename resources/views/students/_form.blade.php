<div class="grid gap-4 md:grid-cols-2">
<label class="text-sm font-semibold">First name<input name="first_name" value="{{ old('first_name',$student->first_name) }}" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="text-sm font-semibold">Last name<input name="last_name" value="{{ old('last_name',$student->last_name) }}" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email',$student->email) }}" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="text-sm font-semibold">Phone<input name="phone" value="{{ old('phone',$student->phone) }}" class="mt-1 w-full rounded-lg border p-3"></label>
<label class="text-sm font-semibold">Course<select name="course_id" required class="mt-1 w-full rounded-lg border p-3"><option value="">Select course</option>@foreach($courses as $course)<option value="{{ $course->id }}" @selected(old('course_id',$student->course_id)==$course->id)>{{ $course->code }} — {{ $course->name }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Status<select name="status" class="mt-1 w-full rounded-lg border p-3">@foreach(['active','deferred','graduated'] as $status)<option value="{{ $status }}" @selected(old('status',$student->status ?: 'active')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Gender<select name="gender" class="mt-1 w-full rounded-lg border p-3"><option value="">Select</option>@foreach(['male','female','other'] as $gender)<option value="{{ $gender }}" @selected(old('gender',$student->gender)===$gender)>{{ ucfirst($gender) }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Date of birth<input name="date_of_birth" type="date" value="{{ old('date_of_birth',$student->date_of_birth?->format('Y-m-d')) }}" class="mt-1 w-full rounded-lg border p-3"></label>
<label class="text-sm font-semibold md:col-span-2">Address<textarea name="address" rows="2" class="mt-1 w-full rounded-lg border p-3">{{ old('address',$student->address) }}</textarea></label>
<label class="text-sm font-semibold md:col-span-2">Passport photo (JPG/PNG/WEBP, max 2MB)<input name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-lg border p-3"></label>
</div>
