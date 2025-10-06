<!DOCTYPE html>
<html lang="en">
  <head>
    @include('user.components.head')
  </head>
  <body>
    <div class="container-scroller">
      @include('user.components.sidebar')
      
      <div class="container-fluid page-body-wrapper">
        @include('user.components.nav')
        
        <div class="main-panel">
          <div class="content-wrapper pb-0">
            <div class="page-header">
              <h3 class="page-title">Update Password</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Profile</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Update Password</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Update Password</h4>
                    <p class="card-description">Update the user password</p>

                    {{-- Blade directives for session and validation errors --}}
                    @if (session()->has('message') || session()->has('error') || session()->has('success'))
                        <div class="alert {{ session()->has('error') ? 'alert-danger' : (session()->has('success') ? 'alert-success' : 'alert-light text-dark') }} p-2">
                            {{ session()->get('message') ?? session()->get('error') ?? session()->get('success') }}
                        </div>
                    @endif
                    
                    @if ($errors->any())
                      <div class="alert alert-danger">
                        <ul>
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif

                    <form class="forms-sample" method="POST" action="{{ url('update-password/' . $user->id) }}">
                      @csrf

                      <div class="form-group">
                        <label for="old_password">Old Password </label>
                        <input type="password" class="form-control" name="old_password" placeholder="Old Password" required/>
                      </div>

                      <div class="form-group">
                        <label for="password">Password </label>
                        <input type="password" class="form-control" name="password" placeholder="New Password" required/>
                      </div>

                      <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required/>
                      </div>
                      
                      <input type="submit" class="btn btn-success me-2" value='Submit' /> 
                      
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @include('user.components.footer')
          
          </div>
        </div>
      </div>
    
    @include('user.components.script')
    
  </body>
</html>