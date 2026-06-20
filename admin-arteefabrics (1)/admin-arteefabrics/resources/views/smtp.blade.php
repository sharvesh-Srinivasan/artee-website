@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">Add New Order Tracking</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('admin.order-tracking.index') }}">Order Tracking</a></li>
               
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Back to Menu</a>
      </div>
   </div>

   @if($errors->any())
      <div class="alert alert-danger">
         <ul class="mb-0">
            @foreach($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
         </ul>
      </div>
   @endif
  
   <div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">SMTP Email Settings</h5>
        </div>
        <div class="card-body">

         @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ url('admin/smtp/update') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="smtp_host" class="form-label">SMTP Host</label>
                    <input type="text" class="form-control" id="smtp_host" name="smtp_host" placeholder="e.g. smtp.mailtrap.io" required value="{{ old('smtp_host', $smtp->smtp_host ?? '') }}">
                    @if($errors->has('smtp_host'))
                        <div class="text-danger">{{ $errors->first('smtp_host') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="smtp_port" class="form-label">SMTP Port</label>
                    <input type="number" class="form-control" id="smtp_port" name="smtp_port" placeholder="e.g. 587" required value="{{ old('smtp_port', $smtp->smtp_port ?? '') }}">
                    @if($errors->has('smtp_port'))
                        <div class="text-danger">{{ $errors->first('smtp_port') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="smtp_username" class="form-label">SMTP Username</label>
                    <input type="text" class="form-control" id="smtp_username" name="smtp_username" placeholder="Enter SMTP username" required value="{{ old('smtp_username', $smtp->smtp_username ?? '') }}">
                    @if($errors->has('smtp_username'))
                        <div class="text-danger">{{ $errors->first('smtp_username') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="smtp_password" class="form-label">SMTP Password</label>
                    <input type="password" class="form-control" id="smtp_password" name="smtp_password" placeholder="Enter SMTP password" required value="{{ old('smtp_password', $smtp->smtp_password ?? '') }}">
                    @if($errors->has('smtp_password'))
                        <div class="text-danger">{{ $errors->first('smtp_password') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="smtp_encryption" class="form-label">Encryption Type</label>
                    <select class="form-select" id="smtp_encryption" name="smtp_encryption" required>
                        <option value="tls" {{ old('smtp_encryption', $smtp->smtp_encryption ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ old('smtp_encryption', $smtp->smtp_encryption ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                        <option value="" {{ old('smtp_encryption', $smtp->smtp_encryption ?? '') == '' ? 'selected' : '' }}>None</option>
                    </select>
                    @if($errors->has('smtp_encryption'))
                        <div class="text-danger">{{ $errors->first('smtp_encryption') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="from_email" class="form-label">From Email Address</label>
                    <input type="email" class="form-control" id="from_email" name="from_email" placeholder="e.g. no-reply@yourdomain.com" required value="{{ old('from_email', $smtp->from_email ?? '') }}">
                    @if($errors->has('from_email'))
                        <div class="text-danger">{{ $errors->first('from_email') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="from_name" class="form-label">From Name</label>
                    <input type="text" class="form-control" id="from_name" name="from_name" placeholder="e.g. Your App Name" required value="{{ old('from_name', $smtp->from_name ?? '') }}">
                    @if($errors->has('from_name'))
                        <div class="text-danger">{{ $errors->first('from_name') }}</div>
                    @endif
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-success">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>




@include('footer')


