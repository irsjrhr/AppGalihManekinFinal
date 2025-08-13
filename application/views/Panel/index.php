
<style type="text/css">
.row_alert .btn_refresh{
    position: absolute;
    top: 10px;
    right: 10px;
}

/*Linimasa*/
.row_linimasa{
    background: none !important;
}
.row_linimasa .col_linimasa_header{
    background: none !important ;
    padding-left: 80px !important;
    display: flex;
}
.row_linimasa .col_card_linimasa{
    margin-right: 20px;
    margin-bottom: 20px;
}
.header_linimasa{
    display: flex;
    flex-direction: row;
    padding: 10px;
    padding-left: 0;
    padding-bottom: 20px;
}
.header_linimasa .col_img_profile{
    width: 70px;
    height: auto;
    text-align: center;
}

.col_img_profile .img_profile_card{
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin: auto;
}
.img_profile_card img{
    width: 100%;
    height: 100%;
    border-radius: inherit;
}
.header_linimasa .col_detail_profile{
    flex: 1;
    /*background: red;*/
}
.col_detail_profile .info_profile_card{
    /*background: green;*/
}
.info_profile_card .nama_profile{
    font-size: 17px;
    font-weight: bolder;
}
.col_detail_profile .waktu_posting{
    font-size: 17px;
    margin-top: 5px;
    color: darkcyan;
}
</style>

<!-- Begin Content Prime - Di header -->

<!-- Container content -->
<div class="container-fluid container_content">

    <!-- Row Header Page -->
    <div class="row row_header_page">
        <!-- Header Page -->
        <div class="col-12 header_page">
            <h1 class="title_page"> Dashboard </h1>
            <p class="sub_title_page">
                Lihat Progress Kamu
            </p>
        </div>
        <!-- End Of Header Page -->        
    </div>
    <!-- End Of Row Header Page -->

    <!-- Row Alert -->
    <style type="text/css">
    .row_alert p{
        margin-bottom: 0;
    }
</style>
<div class="row justify-content-center row_alert" style="background: none;">
    <!-- Col Schedule -->
    <div class="col-md col_schedule text-center" style="background:darkcyan;color: #fff;display: flex;justify-content: center;flex-direction: column;background: black;">

        <a href="<?= base_url('Manekin') ?>" class="btn btn-default">
            <h1 style="color: #fff;">
                Buat Manekin <i class="fas fa-pen"></i>
            </h1>
        </a>
        
    </div>
    <!-- End Of Col Submission -->

    <!-- Col Submission -->
    <div class="col-md-7 col_submission ml-2" style="display: flex;flex-direction: column;justify-content: center;">
        <button class="btn btn-primary btn_refresh ml-2">
            <i class="fas fa-refresh"></i>
        </button>
        <h5 class="text_title" style="font-weight: normal;">
            Selamat Datang 
        </h5>
        <h5 class="text_title" id="nama">
            Selamat Datang 
        </h5>

    </div>
    <!-- End Of Col Submission -->
</div>
<!-- End Of Row Alert -->




</div>
<!-- End Of Container content -->


<div class="shadow"></div>

<!-- End Of Content Prime - Di Footer -->

