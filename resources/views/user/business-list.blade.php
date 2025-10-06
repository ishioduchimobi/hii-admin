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
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">Business List</h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Business</a></li>
                  <li class="breadcrumb-item active" aria-current="page"> Business List </li>
                </ol>
              </nav>
            </div>
            <div class="row">
              
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Business List</h4>
                    <p class="card-description"> List of user <code>business</code>
                    </p>
                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>URL</th>
                            <th>Status</th>
                            <th>Date</th>
                          </tr>
                        </thead>
                        <tbody>

                          @if (isset($business) && count($business) > 0)
                            @foreach ($business as $key => $item)
                              <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone_number }}</td>
                                <td>{{ $item->username }}</td>
                                <td>
                                  @if ($item->status == 1)
                                    <label class="badge badge-success">Active</label>
                                  @else
                                    <label class="badge badge-danger">Inactive</label>
                                  @endif
                                </td>
                                <td>{{ date('M d, Y', strtotime($item->created_at)) }}</td>
                              </tr>
                            @endforeach
                            
                          @else
                            <tr>
                              <td colspan="7" class="text-center">No business found.</td>
                            </tr>
                            
                          @endif
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:../../partials/_footer.html -->
          @include('user.components.footer')

          
          <!-- partial -->
        </div>

      </div>
    
    @include('user.components.script')
    
    {{-- This jQuery library is already included in your script include --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}
    
  </body>
</html>