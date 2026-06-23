<?php include("component/checkSession.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("component/header.php"); ?>
    <title>ระบบติดตามการยืมเงิน</title>
</head>

<body>

    <!-- ======= Header ======= -->
    <?php include("component/navbar.php"); ?>
    <!-- End Header -->

    <!-- ======= Sidebar ======= -->
    <?php include("component/sidebar.php"); ?>
    <!-- End Sidebar-->

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>รายการยืมเงิน</h1>
            <nav>
                <ol class="breadcrumb" style="background-color: #fff;">
                    <li class="breadcrumb-item"><a href="dashboard">หน้าหลัก</a></li>
                    <li class="breadcrumb-item">รายการยืมเงิน</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <div class="content-body">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <hr>
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target=".addBorrow-modal-lg">
                                        เพิ่มรายการ
                                    </button>
                                </div>
                                <hr>
                                <div class="active-member">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped verticle-middle"
                                            id="table-borrow">
                                            <thead class="bg-secondary">
                                                <tr>
                                                    <th class="text-center" style="color:#fff" width="50px">เลขที่ใบยืม
                                                    </th>
                                                    <th class="text-center" style="color:#fff" width="70px">
                                                        วันที่ทำรายการยืม</th>
                                                    <th class="text-center" style="color:#fff" width="70px">ชื่อลูกหนี้
                                                    </th>
                                                    <th class="text-center" style="color:#fff" width="150px">
                                                        ประเภทเงินยืม</th>
                                                    <th class="text-center" style="color:#fff" width="70px">จำนวนเงิน
                                                    </th>
                                                    <th class="text-center" style="color:#fff" width="70px">
                                                        ยอดหนี้คงเหลือ</th>
                                                    <th class="text-center" style="color:#fff" width="70px">เวลาคงเหลือ
                                                    </th>
                                                    <th class="text-center" style="color:#fff" width="150px"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="body-borrow">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- AddBorrowModal -->
                        <div class="modal fade addBorrow-modal-lg" id="addBorrowModal" role="dialog"
                            style="display: none;" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">แบบฟอร์มเพิ่มรายการลูกหนี้</h5>
                                        <button type="button" class="close" data-dismiss="modal"><span>×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="basic-form">
                                                    <div class="form-row">
                                                        <div class="form-group col-md-3 ">
                                                            <label>เลขที่ใบยืม<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" class="form-control" id="val-depb-bill"
                                                                placeholder="กรอกเลขที่ใบยืม" autocomplete="off">
                                                        </div>
                                                        <div class="form-group col-md-3 ">
                                                            <div class="autocomplete">
                                                                <label>ชื่อลูกหนี้<span class="text-danger">
                                                                        *</span></label>
                                                                <input type="text" class="form-control"
                                                                    id="val-depb-name" placeholder="กรอกชื่อลูกหนี้"
                                                                    autocomplete="off">
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>วันที่ทำรายการ<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="date" class="form-control" id="val-date"
                                                                placeholder="กรอกวันที่นำเข้า">
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6" onchange="ojecttive_check()">
                                                            <label>จุดประสงค์การยืม <span class="text-danger">
                                                                    *</span></label>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    style="margin-left: 2px;" name="obj_borrow_name"
                                                                    id="obj_borrow_name_prj">
                                                                <label class="form-check-label" for="flexRadioDefault1"
                                                                    style="margin-left: 20px    ;">
                                                                    โครงการ
                                                                </label>
                                                                <input class="form-check-input" type="radio"
                                                                    style="margin-left: 2px;" name="obj_borrow_name"
                                                                    id="obj_borrow_name_srv" checked>
                                                                <label class="form-check-label" for="flexRadioDefault2"
                                                                    style="margin-left: 20px;">
                                                                    ไปราชการ
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>รายละเอียดการยืม <span class="text-danger">
                                                                    *</span></label>
                                                            <textarea class="form-control" id="val-depb-detail"
                                                                placeholder="กรอกรายละเอียดการยืม"
                                                                autocomplete="off"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-3" id="div_check1">
                                                            <label>วันที่ไปราชการ<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="date" class="form-control" id="val-date-go"
                                                                placeholder="กรอกวันที่นำเข้า">
                                                        </div>
                                                        <div class="form-group col-md-3" id="div_check2">
                                                            <label>วันที่กลับราชการ<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="date" class="form-control" id="val-date-back"
                                                                placeholder="กรอกวันที่นำเข้า">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>จำนวนเงิน<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" class="form-control" min="1"
                                                                placeholder="กรอกจำนวนเงิน" id="val-borrow-amount">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end">
                                                        <button type="button" class="btn btn-secondary mr-2"
                                                            data-dismiss="modal">ปิด</button>
                                                        <button type="submit" class="btn btn-primary"
                                                            onclick="AddBorrow(this)">เพิ่มรายการ</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ReturnDebtModal  -->
                        <div class="modal fade returnDebt-modal-lg" id="returnDebtModal" role="dialog"
                            style="display: none;" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">แบบฟอร์มส่งคืนเงินยืม</h5>
                                        <button type="button" class="close" data-dismiss="modal"
                                            onclick="$('#returnDebtModal').modal('hide')"><span>×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="basic-form">
                                                    <div class="form-row">
                                                        <div class="form-group col-md-12 text-center">
                                                            <label>รายละเอียดลูกหนี้</label><br>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <input type="hidden" id="label-borrow-id">
                                                            <label id="label-dep-name">ชื่อ : </label><br>
                                                            <label id="label-borrow-date">วันที่ยืมเงิน : </label><br>
                                                            <label id="label-borrow-deadline-date">วันครบกำหนดยืมเงิน :
                                                            </label><br>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label id="label-total-borrow-amount">หนี้ทั้งหมด
                                                                :</label><br>
                                                            <label id="label-total-borrow-balance">หนี้คงเหลือ :
                                                            </label>
                                                        </div>
                                                        <div class="form-group col-md-10">
                                                            <label id="label-objective"></label><br>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-12 text-center">
                                                            <label>รายละเอียดการใช้เงินคืน</label><br>
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>วันที่ทำรายการส่งคืนเงินยืม<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="date" class="form-control" id="val-refund-date"
                                                                placeholder="กรอกวันที่นำเข้า">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>ประเภทการส่งใช้เงินยืม<span class="text-danger">
                                                                    *</span></label>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    style="margin-left: 2px;" name="obj_refund_name"
                                                                    id="obj_refund_name_peper">
                                                                <label class="form-check-label" for="flexRadioDefault1"
                                                                    style="margin-left: 20px    ;">
                                                                    ใบสำคัญ
                                                                </label>
                                                                <input class="form-check-input" type="radio"
                                                                    style="margin-left: 2px;" name="obj_refund_name"
                                                                    id="obj_refund_name_money" checked>
                                                                <label class="form-check-label" for="flexRadioDefault2"
                                                                    style="margin-left: 20px;">
                                                                    เงินสด
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div class="form-group col-md-6">
                                                            <label>จำนวนเงิน<span class="text-danger">
                                                                    *</span></label>
                                                            <input type="number" class="form-control" min="1"
                                                                placeholder="กรอกจำนวนเงิน" id="val-refund-amount">
                                                        </div>
                                                        <div class="form-group col-md-6">
                                                            <label>ใบรับเลขที่ ใบเสร็จรับเงินเล่มที่ / เลขที่<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <input type="text" class="form-control" min="1"
                                                                placeholder="กรอก ใบรับเลขที่ ใบเสร็จรับเงินเล่มที่ / เลขที่"
                                                                id="val-refund-bill">
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-end">
                                                        <button type="button" class="btn btn-secondary mr-2"
                                                            data-dismiss="modal"
                                                            onclick="$('#returnDebtModal').modal('hide')">ปิด</button>
                                                        <button type="submit" class="btn btn-primary"
                                                            onclick="AddRefund()">คืนเงิน</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DetailRefund -->
                        <div class="modal fade DetailRefund-modal-xl" id="DetailRefund" role="dialog"
                            style="display: none;" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">รายการส่งใช้เงินยืม</h5>
                                        <button type="button" class="close" onclick="$('#DetailRefund').modal('hide')"
                                            data-dismiss="modal"><span>×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="basic-form">
                                                    <div class="active-member">
                                                        <div class="table-responsive">
                                                            <table
                                                                class="table table-bordered table-striped verticle-middle">
                                                                <thead class="bg-secondary">
                                                                    <tr class="bg-secondary">
                                                                        <th rowspan="2" class="text-center"
                                                                            style="color:#fff;width: 10%">ครั้งที่
                                                                        </th>
                                                                        <th rowspan="2" style="color:#fff">วัน / เดือน /
                                                                            ปี</th>
                                                                        <th colspan="2" class="text-center"
                                                                            style="color:#fff">ประเภทการชำระเงิน
                                                                        </th>
                                                                        <th rowspan="2" class="text-center"
                                                                            style="color:#fff">จำนวนเงิน</th>
                                                                        <th rowspan="2" class="text-center"
                                                                            style="color:#fff">คงค้าง</th>
                                                                        <th rowspan="2" class="text-center"
                                                                            style="color:#fff">ใบรับเลขที่
                                                                            ใบเสร็จรับเงินเล่มที่ / เลขที่</th>
                                                                        <th rowspan="2" class="text-center"
                                                                            style="color:#fff;width: 10%">
                                                                        </th>
                                                                    </tr>
                                                                    <tr class="bg-secondary">
                                                                        <th class="text-center"
                                                                            style="color:#fff;width: 15%;">ใบสำคัญ</th>
                                                                        <th class="text-center"
                                                                            style="color:#fff;width: 15%;">เงินสด</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="body-refund_detail">

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <?php //include("component/footer.php"); ?>
    <!-- End Footer -->

    <!-- ======= Script ======= -->
    <?php include("component/script.php"); ?>

    <script>
    $(document).ready(async function() {
        await getDataBorrow(0).then(async () => writeTable("#table-borrow"))
    }); //end ready function


    async function getDataBorrow(reload) {

        if (reload == 1) {
            $("#table-borrow").DataTable().destroy();
        }

        const url = "./controller/BorrowController.php?getDataBorrow=1";

        await axios({
            method: 'get',
            url: url,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
        }).then((res) => {
            const body_borrow = document.getElementById("body-borrow");

            body_borrow.innerHTML = "";

            res.data.forEach((element, i) => {
                //console.log(res.data)
                body_borrow.innerHTML +=
                    `
                    <tr>
                        <td class="text-center">${element.borrow_bill}</td>
                        <td class="text-center">${FormatToThaiDate(element.borrowDate)}</td>
                        <td class="text-center">${element.debtor_name}</td>
                        <td class="text-center">${element.objective_name} <br>( ${element.borrow_detail == null ? "-" : element.borrow_detail} )</td>
                        <td class="text-center">${parseFloat(element.borrow_amount).toLocaleString()} บาท</td>
                        <td class="text-center">${element.refund_balance.toLocaleString()} บาท</td>
                        <td class="text-center">
                        ${ element.objective_name == 'ไปราชการ' && element.Remaining_days > 15 ? FormatToThaiDate(element.deadlineDate) + '<br>(ยังไม่ครบวันเริ่มคืนเงิน)' 
                          :element.Remaining_days <= 0 ? FormatToThaiDate(element.deadlineDate) + '<br>(0 วัน)' :
                           ` ${FormatToThaiDate(element.deadlineDate)} <br>( ${element.Remaining_days} วัน) `}</td>
                        <td class="text-right">
                            <button title="รายละเอียดรายการส่งใช้เงินยืม" class="btn btn-success" type="button" 
                                data-jsonRefund='${JSON.stringify(element)}'
                                onclick="DetailRefundModal(${element.borrow_id})"><i class="bx bx-detail"></i></button>
                            <button class="btn btn-warning text-white" type="button" 
                                data-jsonBorrow='${JSON.stringify(element)}'
                                onclick="DetailBorrowModal(this)">คืนหนี้</button>
                            <button type="button" class="btn btn-outline-danger" 
                                onclick ="DeleteBorrowReund(${element.borrow_id})"><i class="bx bxs-trash"></i></button>
                        </td>
                    </tr>
                    `;
            });
        })
    }

    async function ojecttive_check() {

        let obj_borrow_name_prj = document.getElementById("obj_borrow_name_prj");
        let obj_borrow_name_srv = document.getElementById("obj_borrow_name_srv");

        let obj_name = "";
        if (obj_borrow_name_srv.checked) {
            obj_name = "ไปราชการ"
            document.getElementById("div_check1").style.display = "block";
            document.getElementById("div_check2").style.display = "block";
        } else if (obj_borrow_name_prj.checked) {
            obj_name = "โครงการ "
            document.getElementById("div_check1").style.display = "none";
            document.getElementById("div_check2").style.display = "none";
            document.getElementById("val-date-go").value = "";
            document.getElementById("val-date-back").value = "";
        }

    }

    async function AddBorrow() {

        let debp_name = document.getElementById("val-depb-name").value;
        let date = document.getElementById("val-date").value;
        let amount = document.getElementById("val-borrow-amount").value;

        let obj_name = "";
        let obj_borrow_name_prj = document.getElementById("obj_borrow_name_prj");
        let obj_borrow_name_srv = document.getElementById("obj_borrow_name_srv");

        let date_go = document.getElementById("val-date-go").value;
        let date_back = document.getElementById("val-date-back").value;

        let borrow_detail = document.getElementById("val-depb-detail").value;
        let borrow_bill = document.getElementById("val-depb-bill").value

        if (obj_borrow_name_srv.checked) {
            obj_name = "ไปราชการ"
        } else if (obj_borrow_name_prj.checked) {
            obj_name = "โครงการ"
        }

        if (!debp_name || !date || !amount || !obj_name || !borrow_detail || !borrow_bill) {
            Swal.fire({
                icon: 'warning',
                text: 'กรุณากรอกข้อมูลให้ครบถ้วน',
                showConfirmButton: false,
                timer: 1500
            })
        } else {

            let jsonData = {
                debp_name: debp_name,
                date: date,
                amount: amount,
                obj_name: obj_name,
                date_go: date_go,
                date_back: date_back,
                borrow_detail: borrow_detail,
                borrow_bill: borrow_bill,
                "insertBorrow": true
            }

            if (obj_name == "ไปราชการ") {
                if (!date_go || !date_back) {
                    Swal.fire({
                        icon: 'warning',
                        text: 'กรุณากรอกข้อมูลวันที่ไป-กลับ ราชการ',
                        showConfirmButton: false,
                        timer: 1500
                    })
                } else {
                    addBorrow(jsonData)
                }
            } else {
                addBorrow(jsonData)
            }

        }

    }

    async function addBorrow(jsonData) {
        const url = "./controller/BorrowController.php";
        await axios({
            method: 'post',
            url: url,
            data: jsonData,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
        }).then((res) => {
            // console.log(res.data)
            if (res.data == "success") {
                Swal.fire({
                    position: 'top-center',
                    icon: 'success',
                    title: 'เพิ่มรายการยืมสำเร็จ',
                    showConfirmButton: false,
                    timer: 1500
                }).then(async () => {
                    await getDataBorrow(1).then(async () => writeTable("#table-borrow"))
                    ClearBorrowModal()
                })
            } else if (res.data == "ไม่สามารถยืมได้ เนื่องจากลูกหนี้ยังติดค้างชำระ") {
                Swal.fire({
                    icon: 'warning',
                    title: 'ไม่สามารถทำรายการยืมได้',
                    text: 'เนื่องจากลูกหนี้ยังติดค้างชำระ',
                    showConfirmButton: false,
                    timer: 1500
                })
            }
        })
    }
    async function DetailBorrowModal(Data) {
        $("#returnDebtModal").modal("show");

        const jsonStrData = Data.getAttribute("data-jsonBorrow")
        const jsonParseData = JSON.parse(jsonStrData)

        document.getElementById("label-dep-name").innerHTML = "ชื่อ : " + jsonParseData.debtor_name;
        document.getElementById("label-borrow-date").innerHTML = "วันที่ยืมเงิน : " + FormatToThaiDate(jsonParseData
            .borrowDate);
        document.getElementById("label-borrow-deadline-date").innerHTML = "วันที่ครบกำหนดคืนเงิน : " +
            FormatToThaiDate(jsonParseData
                .deadlineDate);
        document.getElementById("label-objective").innerHTML = "จุกประสงค์การยืม : " + jsonParseData
            .objective_name + " (" + jsonParseData
            .borrow_detail + ")";
        document.getElementById("label-total-borrow-amount").innerHTML = "หนี้ทั้งหมด : " + parseInt(jsonParseData
            .borrow_amount).toLocaleString() + " บาท";
        document.getElementById("label-total-borrow-balance").value = jsonParseData.Refund_Balance;
        document.getElementById("label-total-borrow-balance").innerHTML = "หนี้คงเหลือ : " + jsonParseData
            .Refund_Balance.toLocaleString() + " บาท";
        document.getElementById("label-borrow-id").value = jsonParseData.borrow_id;

    }

    async function AddRefund() {
        let totalBalance;
        let totalRefund_amount;

        let borrow_id = document.getElementById("label-borrow-id").value;
        let balance = document.getElementById("label-total-borrow-balance").value;
        let refund_date = document.getElementById("val-refund-date").value;
        let refund_amount = document.getElementById("val-refund-amount").value;
        let refund_bil = document.getElementById("val-refund-bill").value;

        totalBalance = parseFloat(balance).toFixed(2);
        totalRefund_amount = parseFloat(refund_amount).toFixed(2);

        let obj_name = "";
        let obj_refund_name_money = document.getElementById("obj_refund_name_money");
        let obj_refund_name_peper = document.getElementById("obj_refund_name_peper");


        if (obj_refund_name_money.checked) {
            obj_name = "เงินสด"
        } else if (obj_refund_name_peper.checked) {
            obj_name = "ใบสำคัญ"
        }

        if (!refund_date || !refund_amount || !refund_bil || !obj_name) {
            Swal.fire({
                icon: 'warning',
                text: 'กรุณากรอกข้อมูลให้ครบถ้วน',
                showConfirmButton: false,
                timer: 1500
            })
        } else {
            // console.log(totalBalance)
            // console.log(totalRefund_amount)

            if (parseFloat(totalRefund_amount) > parseFloat(totalBalance)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'กรอกจำนวนเกินหนี้คงเหลือ',
                    showConfirmButton: false,
                    timer: 1500
                })
            } else {

                let jsondata = {
                    "refund_date": refund_date,
                    "obj_name": obj_name,
                    "refund_amount": parseFloat(totalRefund_amount) ,
                    "refund_bill": refund_bil,
                    "borrow_id": borrow_id,
                    "insertRefund": "insertRefund"
                }

                // console.log(jsondata)
                
                totalBalance = parseFloat(totalBalance).toFixed(2) - parseFloat(totalRefund_amount).toFixed(2);
                document.getElementById("label-total-borrow-balance").innerHTML = "หนี้คงเหลือ : " + totalBalance
                    .toLocaleString() + " บาท";
                document.getElementById("label-total-borrow-balance").value = totalBalance;
                // console.log(totalBalance.toFixed(2))

                const url = "./controller/RefundController.php";

                await axios({
                    method: 'post',
                    url: url,
                    data: jsondata,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                }).then((res) => {
                    //console.log(res.data)
                    if (res.data == "success") {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'success',
                            title: 'บันทึกรายการคืนเงินสำเร็จ',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(async () => {
                            await getDataBorrow(1).then(async () => writeTable("#table-borrow"))
                            ClearRefundModal()
                        })
                    } else if (res.data == "คืนเงินเสร็จสิ้น") {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'success',
                            title: 'คืนหนี้ทั้งหมดเสร็จสิ้นแล้ว',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(async () => {
                            await getDataBorrow(1).then(async () => writeTable("#table-borrow"))
                            ClearRefundModal()
                            $("#returnDebtModal").modal("hide");
                        })
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถทำรายการคืนเงินได้',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    }
                })
            }


        }

    }

    async function ClearBorrowModal() {
        document.getElementById("val-depb-name").value = "";
        document.getElementById("val-date").value = "";
        document.getElementById("val-borrow-amount").value = "";
        document.getElementById("val-depb-bill").value = "";
        document.getElementById("val-depb-detail").value = "";
    }

    async function ClearRefundModal() {
        document.getElementById("val-refund-date").value = "";
        document.getElementById("val-refund-amount").value = "";
        document.getElementById("val-refund-bill").value = "";
    }

    async function DetailRefundModal(borrow_id) {
        $("#DetailRefund").modal("show");
        //console.log(borrow_id)

        const url = "./controller/RefundController.php?getDataRefund=1&borrow_id=" +
            borrow_id;

        await axios({
            method: 'GET',
            url: url,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
        }).then((res) => {
            let checkLength = res.data.length;

            const body_refund_detail = document.getElementById("body-refund_detail");

            body_refund_detail.innerHTML = "";
            if (res.data.length == 0) {
                return (body_refund_detail.innerHTML =
                    `<tr><td colspan="7" class="text-center"> <h4 style="margin:0">ยังไม่มีข้อมูล</h4> </td></tr>`
                );
            }

            let balance;

            res.data.forEach((element, i) => {

                if (i == 0) {
                    balance = element.refund_log_balance;
                } else {
                    balance = balance - element.refund_log_amount;
                }

                body_refund_detail.innerHTML +=
                    `
                    <tr>
                        <td class="text-center" style="font-weight: bold;">${i+1}</td>
                        <td style="font-weight: bold;">${FormatToThaiDate(element.Refund_log_date)}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_obj_type == "ใบสำคัญ" ? "✓" : "-"}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_obj_type == "เงินสด" ? "✓" : "-"}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_amount == null ? "-" : element.refund_log_amount.toLocaleString()}</td>
                        <td class="text-center" style="font-weight: bold;">${balance.toLocaleString()}</td>
                        <th class="text-center" style="font-weight: bold;">${element.refund_log_bill == null ? "-" : element.refund_log_bill}</th>
                        
                        ${ element.refund_log_amount == null 
                            ? `<th></th>` 
                            : `<th>
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick ="deleteRefundLog(${element.refund_log_id},${element.refund_log_amount},${element.refund_id})"><i class="bx bxs-trash"></i></button>
                              </th>`}
                   </tr>
                    `;
            });
        })

    }

    async function DeleteBorrowReund(borrow_id) {

        Swal.fire({
            title: 'ยืนยันการลบรายการคืนเงิน !!',
            text: "ต้องการลบรายการคืนเงินใช่หรือไม่ ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then(async (result) => {
            if (result.isConfirmed) {
                const url = "./controller/BorrowController.php?DeleteBorrowRefund=1&borrow_id=" +
                    borrow_id;

                await axios({
                    method: 'get',
                    url: url,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                }).then((res) => {
                    // console.log(res.data)
                    if (res.data == "success") {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'success',
                            title: 'ลบรายการคืนเงินสำเร็จ',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(async () => {
                            await getDataBorrow(1).then(async () => writeTable(
                                "#table-borrow"))
                        })
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถทำรายการได้',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    }
                })
            }
        })
    }

    async function deleteRefundLog(refund_log_id, refund_log_amount, refund_id) {
        //console.log(refund_log_id, refund_log_amount, refund_id)

        let jsondata = {
            refund_id: refund_id,
            refund_log_id: refund_log_id,
            refund_log_amount: refund_log_amount,
            deleteRefundLog: "deleteRefundLog"
        }

        const url = "./controller/RefundController.php";

        Swal.fire({
            title: 'ยืนยันการลบรายการคืนเงิน !!',
            text: "ต้องการลบรายการคืนเงินใช่หรือไม่ ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'ยืนยันการลบ',
            cancelButtonText: 'ยกเลิก'
        }).then(async (result) => {
            if (result.isConfirmed) {
                await axios({
                    method: 'post',
                    url: url,
                    data: jsondata,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                }).then((res) => {
                    if (res.data == "success") {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'success',
                            title: 'ลบรายการคืนเงินสำเร็จ',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(async () => {
                            await getDataBorrow(1).then(async () => writeTable(
                                "#table-borrow"))
                            $('#DetailRefund').modal('hide');
                        })
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'เกิดข้อผิดพลาด',
                            text: 'ไม่สามารถลบรายการคืนเงินได้',
                            showConfirmButton: false,
                            timer: 1500
                        })
                    }
                })
            }
        })




    }
    </script>
</body>

</html>