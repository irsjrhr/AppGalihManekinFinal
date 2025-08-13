

<!-- Container Content -->
<div class="container-fluid container_content">
    <!-- Batas bungkus semua elemen content dibuat -->


    <!-- Row Header Page -->
    <div class="row row_header_page">
        <!-- Header Page -->
        <div class="col-12 header_page">
            <h1 class="title_page"> My Course Mentor </h1>
            <p class="sub_title_page">
                Course yang kamu buat
            </p>
        </div>
        <!-- End Of Header Page -->        
    </div>
    <!-- End Of Row Header Page -->
    <!-- Row Optional Page -->
    <div class="row row_optional_page row_course row_course_header justify-content-center">
        <div class="col-12" style="display: flex;">
            <div class="form-group form_search">
                <form>
                    <input type="text" class="form-control" name="" placeholder="Cari course kamu disini">
                    <button class="btn btn-secondary" style="margin-right: 10px;margin-left: 10px;">  
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            <button class="btn btn-success" data-toggle="modal" data-target="#modal_tambah" style="width:auto;">
                <i class="fas fa-plus"></i>
                <span> Tambah </span>
            </button>
            <button class="btn btn-primary ml-2" id="load_course_mentor" style="width:auto;">
                <i class="fas fa-recycle"></i>
                <span> Load </span>
            </button>
        </div>
    </div>
    <!-- End Of Row Optional Page -->

    <!-- Course -->
    <div class="row">
        <div class="col-12">
            <div class="container-fluid">
                <!-- row course - my_course -->
                <div class="row row_course justify-content-center" id="manekin_data">
                    <!-- Diisi oleh box course  -->


                </div>
                <!-- end of row course -->

            </div>
        </div>
    </div>
    <!-- End Of Course -->

</div>
<!-- End Of Container Content -->

<div class="shadow"></div>


<!-- Modal Tambah -->
<div class="modal fade" id="modal_tambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"> Form Tambah Data </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="container_form" style="max-height: 400px;overflow: auto;">
                    <h5> Thumb File : </h5>
                    <!-- Untuk ambil source thumb -->
                    <form class="form_file_upload" id="form_source_thumb"></form>

                    <h5> Model File (.glb) : </h5>
                    <!-- Untuk ambil source model -->
                    <form class="form_file_upload" id="form_source_model"></form>

                    <form  method="post" action="course">
                        <div class="form-group">
                            <label> Nama Model : </label>
                            <input autosave type="text" name="nama_model" class="form-control" required placeholder="Nama Model">
                        </div>
                        <div class="form-group">
                            <label> Kategori : </label>
                            <select class="form-control" name="kategori">
                                <option value="rambut"> Rambut </option>
                                <option value="kepala"> Kepala </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label> Gender : </label>
                            <select class="form-control" name="gender">
                                <option value="men"> Laki </option>
                                <option value="woman"> Perempuan </option>
                            </select>
                        </div>

                        <input type="hidden" name="id_file_thumb">
                        <input type="hidden" name="source_file_thumb">
                        <input type="hidden" name="id_file_model">
                        <input type="hidden" name="source_file_model">

                        <div class="form-group">
                            <button name="submit" type="submit" class="form-control btn btn-success">
                                SUBMIT
                            </button>
                        </div>

                    </div>


                </form>

            </div>

        </div>
    </div>
</div>

<!-- End Of Main content -->
