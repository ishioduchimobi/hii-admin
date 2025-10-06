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
              <h3 class="page-title">Create Business</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Business</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Create Business</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Create Business</h4>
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

                    <form class="forms-sample" method="POST" action="{{ url('create-business') }}" enctype="multipart/form-data">
                      @csrf

                      <div class="form-group">
                        <label for="name">Name *</label>
                        <input type="text" class="form-control" name="name" placeholder="Name" required/>
                      </div>

                      <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea class="form-control" name="description" rows="4" required></textarea>
                      </div>

                      <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" class="form-control" name="email" placeholder="Email" required/>
                      </div>

                      <div class="form-group">
                        <label for="phone_number">Phone Number *</label>
                        <input type="text" class="form-control" name="phone_number" placeholder="Phone" required/>
                      </div>

                      <div class="form-group">
                        <label for="address">Address *</label>
                        <input type="text" class="form-control" name="address" placeholder="Address" required/>
                      </div>

                      <div class="form-group">
                        <label for="url">Url Name *</label>
                        <input type="text" class="form-control" name="url" placeholder="Url" required/>
                      </div>

                      <div class="form-group">
                        <label for='logo'>Logo *</label>
                        <input type="file" name="logo" class="file-upload-default" accept=".jpg,.jpeg,.png" required/>
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info py-0" disabled placeholder="Upload Image" />
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button"> Upload </button>
                          </span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="industry">Industry *</label>
                        <select class="form-control" name="industry" placeholder="Industry" required>
                          <option value="" disabled selected>Select Industry</option>
                          @if (!empty($industries) && $industries->count())
                            @foreach ($industries as $industry)
                              <option value='{{ $industry->id }}'>{{ $industry->name }}</option>
                            @endforeach
                          @else
                            <option value="">No industries available</option>
                          @endif
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="country">Country *</label>
                        <select class="form-control" id="country" name="country" required>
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
                        <select class="form-control" id="state" name="state" required>
                            <option value="" disabled selected>Select a State</option>
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="city">City *</label>
                        <select class="form-control" id="city" name="city">
                            <option value="" disabled selected>Select a City</option>
                        </select>
                      </div>

                      {{-- Subscriptions section is missing, but should be handled similarly to industries/countries --}}
                      {{-- <div class="form-group">
                        <label for="subscriptions">Subscriptions *</label>
                        <select class="form-control" name="subscriptions" placeholder="Select Users" required>
                          ...
                        </select>
                      </div> --}}

                      <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" class="form-control" name="password" placeholder="Password" required/>
                      </div>

                      <div class="form-group">
                        <label for="confirm_password">Confirm Password *</label>
                        <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required/>
                      </div>
                      
                      <input type="submit" class="btn btn-success me-2" value='Submit' /> 
                      {{-- <button class="btn btn-light" type="reset">Cancel</button> --}}
                      <a href="{{url('create-database')}}" class="btn btn-primary">create database</a>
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
    
    {{-- This jQuery library is already included in your script include --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}

    <script>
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
    </script>
    
  </body>
</html>