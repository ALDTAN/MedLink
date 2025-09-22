<!DOCTYPE html>
<html lang="en">

<head>
    <title>Patients</title>
    @include('header')
</head>

<body class="g-sidenav-show  bg-gray-100">
    @extends('layouts.app')
    @section('content')


        <div class="container">
            <div class="row">
              
                
              
               
                <center class="my-3">
                    <h4>PATIENT LIST</h4>
                </center>
                <!-- <div class="col-3">-->
                <!--<input style="font-size: 12px;" type="text" class="form-control" id="drug_name_de"-->
                <!--                    name="drug_name_de" placeholder="Search Using BarCode ID" value="" onkeyup="searchFunction()"> -->
                <!--</div>-->
                <form action="{{route('patient_list.search')}}" method="post">
                    @csrf
                    <div class="container text-center">
                        @error('keyword')
                            <div role="alert" id="alert-dialog"
                                class="alert m-2 rounded alert-danger alert-dismissible fade show flex-end">
                                {{ $message }}<button id='close-alert' type="button" class="close" data-dismiss="alert"
                                    aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button></div>
                        @enderror
                        <div class="d-flex flex-column flex-md-row align-items-center justify-content-start">
                            <div class=" d-flex  col-md-6 text-start" style="margin-left:-30px;" >
                                <input style=" font-size: 12px;" type="text" class="form-control" id="keyword"
                                    name="keyword" placeholder="Keyword for Search" value="">

                            </div>
                            <div class="col-3 d-flex gap-2 mt-2 align-items-center">
                                <button type="submit" style="border-radius:5px;"  class="btn  btn-info btn-sm"><b>Search</b></button>
                                <a href="{{ route('patient_list.view') }}"><button onclick="add();" type="button"
                                        name="clear" style="border-radius:5px;"  class="btn  btn-info btn-sm"><b>Clear</b></button></a>
                            </div>
                            <div class="col-3 d-flex gap-2 mt-2 justify-content-end">
                               <a href="{{route('patientaddview')}}"><button style="border-radius:5px;" type="button" class="btn  btn-primary btn-sm"><b> Add Patient</b></button></a> 

                            </div>
                        </div>
                    </div>
                </form>
                <div class="col-12 overflow-scroll my-2" style="height: 65vh; background-color:#d1dfec;">
                    <div class="card-body">
                        @include('patientList')
                    </div>

                </div>
                          <!-- Pagination Links -->
                                        <div class="mt-3 d-flex justify-content-center">
                                            {{ $patient_list->links() }}
                                        </div>
            </div>
        </div>
    @endsection
    @include('footer')
</body>
<script>
    function add() {
        document.getElementById('name').value = "";
        var family_name = document.getElementById("family_name");
        family_name.selectedIndex = 0;
        var gender = document.getElementById("gender");
        gender.selectedIndex = 0;
    }
    function searchFunction() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("drug_name_de");
  filter = input.value.toUpperCase();
  table = document.getElementById("example1");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[0];
    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }       
  }
}


</script>

</html>

