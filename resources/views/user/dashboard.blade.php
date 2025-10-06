<!DOCTYPE html>
<html lang="en">
  <head>
    @include('user.components.head')
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
        @include('user.components.sidebar')
      
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial -->
        <!-- partial:partials/_navbar.html -->
        @include('user.components.nav')
        
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper pb-0">
            {{-- <div class="page-header flex-wrap">
              <div class="header-left">
                <button class="btn btn-primary mb-2 mb-md-0 me-2"> Create new document </button>
                <button class="btn btn-outline-primary bg-white mb-2 mb-md-0"> Import documents </button>
              </div>
              <div class="header-right d-flex flex-wrap mt-2 mt-sm-0">
                <div class="d-flex align-items-center">
                  <a href="#">
                    <p class="m-0 pe-3">Dashboard</p>
                  </a>
                  <a class="ps-3 me-4" href="#">
                    <p class="m-0">ADE-00234</p>
                  </a>
                </div>
                <button type="button" class="btn btn-primary mt-2 mt-sm-0 btn-icon-text">
                  <i class="mdi mdi-plus-circle"></i> Add Prodcut </button>
              </div>
            </div> --}}
            <!-- first row starts here -->
            <div class="row card-img py-3 mb-5">
              <div class="col-md-6">
                <h4 class="card-title text-white">Download Offline Version</h4>
                <p class="card-description text-light mb-1"> Lorem ipsum, doloritatis iste expedita sed ipsum reiciendis vitae! Fugit, quibusdam assumenda. </p>
                <div class="template-demo">
                  <a href="#" class="btn btn-light btn-large btn-icon-text">
                    <i class="mdi mdi-download btn-icon-prepend"></i> Download Server </a>
                  <a href="#" class="btn btn-success btn-large btn-icon-text">
                    <i class="mdi mdi-download btn-icon-prepend"></i> Download Client </a>
                </div>
              </div>
            </div>

            <!-- last row starts here -->
            <div class="row">
              <div class="col-12 stretch-card grid-margin">
                <div class="card color-card-wrapper">
                  <div class="card-body" style="padding-top: 30px">
                    {{-- <img class="img-fluid card-top-img w-100" src="assets/images/bg_card.png" alt="" /> --}}
                    <div class="d-flex flex-wrap justify-content-around color-card-outer">

                      <div class="col-6 p-0 mb-4">
                        <div class="color-card w-100 primary m-auto">
                          <i class="mdi mdi-clock-outline"></i>
                          <p class="font-weight-semibold mb-0">Business</p>
                          <span class="small">15 Packages</span>
                        </div>
                      </div>
                      
                      <div class="col-6 p-0 mb-4">
                        <div class="color-card w-100 bg-success m-auto">
                          <i class="mdi mdi-tshirt-crew"></i>
                          <p class="font-weight-semibold mb-0">Active License</p>
                          <span class="small">72 Items</span>
                        </div>
                      </div>
                      <div class="col-6 p-0">
                        <div class="color-card w-100 bg-info m-auto">
                          <i class="mdi mdi-trophy-outline"></i>
                          <p class="font-weight-semibold mb-0">Arrived</p>
                          <span class="small">34 Upgraded</span>
                        </div>
                      </div>
                      <div class="col-6 p-0">
                        <div class="color-card w-100 bg-danger m-auto">
                          <i class="mdi mdi-presentation"></i>
                          <p class="font-weight-semibold mb-0">Reported</p>
                          <span class="small">72 Support</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
            @include('user.components.footer')
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    
    @include('user.components.script')
    
  </body>
</html>