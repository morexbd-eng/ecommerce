@props(['user' => null])

<div class="card">
    <div class="card-body">
        <form action="{{ $user ? route('users.update', $user->id) : route('users.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="userForm">
            @csrf
            @if($user)
                @method('PUT')
            @endif

            <div class="form-group">
                <x-input 
                    name="name"
                    label="Name"
                    placeholder="Enter user name"
                    :required="true"
                    :value="$user->name ?? ''"
                />
            </div>

            <div class="form-group">
                <x-input
                    name="email"
                    label="Email"
                    placeholder="Enter user email"
                    type="email"
                    :required="true"
                    :value="$user->email ?? ''"
                />
            </div>

            <div class="form-group">
                <x-input 
                    name="phone"
                    label="Phone"
                    placeholder="Enter user phone"
                    :required="true"
                    :value="$user && $user->detail ? $user->detail->phone : ''"
                />
            </div>

            <div class="form-group">
                <x-select
                    name="status"
                    label="Status"
                    :options="['1' => 'Active', '0' => 'Inactive']"
                    :required="true"
                    :value="$user->status ?? '1'"
                />
            </div>

            {{-- Submit Section --}}
            <div class="submit-section mt-4">
                <x-primary-button type="submit" :block="true">
                    {{ $user ? 'Update User' : 'Create User' }}
                </x-primary-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('userForm')?.addEventListener('submit', async function(e)
{
    e.preventDefault();    
    const form = e.target;
    const formData = new FormData(form);
    const url = form.action;
    const method = form.querySelector('input[name="_method"]')?.value || 'POST';
    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        if (response.ok) {
            toastr.success(data.message);
            if (!method === 'PUT') {
                form.reset();
            }
            window.location.href = "{{ route('users.index') }}";
        } else {
            toastr.error(data.message);
        }
    } catch (error) {
        toastr.error('An error occurred: ' + error.message);
    }
});
</script>
@endpush