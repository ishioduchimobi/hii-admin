<!DOCTYPE html>
<html lang="en">
  <head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
              <h3 class="page-title">Edit Profile</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Profile</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Edit Profile</h4>
                    <p class="card-description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sint cupiditate perspiciatis tenetur </p>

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

                    <form class="forms-sample" method="post" action="{{ url('update-profile') }}" enctype="multipart/form-data">
                      @csrf

                      <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" class="form-control" name="first_name" value="{{ $user->first_name }}" />
                      </div>

                      <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" class="form-control" name="last_name" value="{{ $user->last_name }}" />
                      </div>

                      <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" class="form-control" name="phone_number" value="{{ $user->phone_number }}" />
                      </div>

                      <div class="form-group">
                        <label for='icon'>Profile</label>
                        <input type="file" name="icon" class="file-upload-default" accept=".jpg,.jpeg,.png" />
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info py-0" disabled placeholder="Upload Image" />
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button"> Upload </button>
                          </span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="country">Country *</label>
                        <select class="form-control" id="country" name="country" >
                          <option value="" disabled selected>Select Country</option>
                          @if (!empty($country) && $country->count())
                            @foreach ($country as $singleCountry)
                              <option value='{{ $singleCountry->id }}'>{{ $singleCountry->name }}</option>
                            @endforeach
                          @else
                            <option value="">No countries available</option>
                          @endif
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="state">State *</label>
                        <select class="form-control" id="state" name="state" >
                            <option value="" disabled selected>Select a State</option>
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="city">City *</label>
                        <select class="form-control" id="city" name="city">
                            <option value="" disabled selected>Select a City</option>
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" class="form-control" placeholder="dd/mm/yyyy" name="dob"/>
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

    {{-- <script>
      $(document).ready(function() {
          // Initialize Select2 on the country dropdown
          $('#country').select2();

          // Initialize Select2 on the state dropdown
          $('#state').select2();

          // Initialize Select2 on the city dropdown
          $('#city').select2();

          // The dependent dropdown logic from before remains the same
          $('#country').on('change', function() {
              var countryID = $(this).val();
              if (countryID) {
                  $.ajax({
                      url: '/get-states/' + countryID,
                      type: "GET",
                      dataType: "json",
                      success: function(data) {
                          $('#state').empty();
                          $('#state').append('<option value="" disabled selected>Select a State</option>');
                          $.each(data, function(key, value) {
                              $('#state').append('<option value="' + key + '">' + value + '</option>');
                          });
                          // Re-initialize Select2 for the updated state dropdown
                          $('#state').select2();
                          $('#city').empty();
                          $('#city').append('<option value="" disabled selected>Select a City</option>');
                          // Re-initialize Select2 for the city dropdown
                          $('#city').select2();
                      }
                  });
              } else {
                  $('#state').empty();
                  $('#city').empty();
              }
          });

          $('#state').on('change', function() {
              var stateID = $(this).val();
              if (stateID) {
                  $.ajax({
                      url: '/get-cities/' + stateID,
                      type: "GET",
                      dataType: "json",
                      success: function(data) {
                          $('#city').empty();
                          $('#city').append('<option value="" disabled selected>Select a City</option>');
                          $.each(data, function(key, value) {
                              $('#city').append('<option value="' + key + '">' + value + '</option>');
                          });
                          // Re-initialize Select2 for the updated city dropdown
                          $('#city').select2();
                      }
                  });
              } else {
                  $('#city').empty();
              }
          });
      });
    </script> --}}
    
  </body>
</html>