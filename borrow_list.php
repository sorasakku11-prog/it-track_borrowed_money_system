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
            <h1>รายการยืมเงินทั้งหมดที่ส่งคืนครบแล้ว</h1>
            <nav>
                <ol class="breadcrumb" style="background-color: #fff;">
                    <li class="breadcrumb-item"><a href="dashboard">หน้าหลัก</a></li>
                    <li class="breadcrumb-item active">บันทึกรายการยืมเงินทั้งหมด</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <div class="content-body">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <hr style=" visibility: hidden;">
                                <div class="active-member">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped verticle-middle"
                                            id="table-borrowlist">
                                            <thead class="bg-secondary">
                                                <tr>
                                                    <th class="text-center" style="color:#fff">เลขที่ใบยืม</th>
                                                    <th class="text-center" style="color:#fff">ชื่อลูกหนี้</th>
                                                    <th class="text-center" style="color:#fff">ประเภทเงินยืม</th>
                                                    <th class="text-center" style="color:#fff">จุดประสงค์การยืม</th>
                                                    <th class="text-center" style="color:#fff">วันที่ครบกำหนด</th>
                                                    <th class="text-center" style="color:#fff">จำนวนเงิน (บาท)</th>
                                                    <th class="text-center" style="color:#fff">รายละเอียด</th>
                                                </tr>
                                            </thead>
                                            <tbody id="body-borrow_list">

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- #/ container -->
        </div>

        <!-- DetailRefund -->
        <div class="modal fade DetailRefund-modal-xl" id="DetailRefund" role="dialog" style="display: none;"
            aria-hidden="true">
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
                                            <table class="table table-bordered table-striped verticle-middle">
                                                <thead class="bg-secondary">
                                                    <tr class="bg-secondary">
                                                        <th rowspan="2" class="text-center"
                                                            style="color:#fff;width: 10%">ครั้งที่
                                                        </th>
                                                        <th rowspan="2" style="color:#fff">วัน / เดือน /
                                                            ปี</th>
                                                        <th colspan="2" class="text-center" style="color:#fff">
                                                            ประเภทการชำระเงิน
                                                        </th>
                                                        <th rowspan="2" class="text-center" style="color:#fff">จำนวนเงิน
                                                        </th>
                                                        <th rowspan="2" class="text-center" style="color:#fff">คงค้าง
                                                        </th>
                                                        <th rowspan="2" class="text-center" style="color:#fff">
                                                            ใบรับเลขที่
                                                            ใบเสร็จรับเงินเล่มที่ / เลขที่</th>
                                                        <th rowspan="2" class="text-center" style="color:#fff">
                                                        </th>
                                                    </tr>
                                                    <tr class="bg-secondary">
                                                        <th class="text-center" style="color:#fff;width: 15%;">ใบสำคัญ
                                                        </th>
                                                        <th class="text-center" style="color:#fff;width: 15%;">เงินสด
                                                        </th>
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

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <?php //include("component/footer.php"); 
    ?>
    <!-- End Footer -->

    <!-- ======= Script ======= -->
    <?php include("component/script.php"); ?>

    <script>
    $(document).ready(async function() {
        await getDataBorrowList(0).then(async () => writeTable("#table-borrowlist"))
        // await getDataBorrowList();
    }); //end ready function


    async function getDataBorrowList(reload) {
        const url = "./controller/ReportController.php?getDataborrowList=1";

        if (reload == 1) {
            $("#table-borrowlist").DataTable().destroy();
        }

        await axios({
            method: 'get',
            url: url,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
        }).then((res) => {
            const body_borrow_list = document.getElementById("body-borrow_list");

            body_borrow_list.innerHTML = "";
            if (res.data.length == 0) {
                return (body_import.innerHTML =
                    `<tr><td colspan="7" class="text-center"> <h4 style="margin:0">ยังไม่มีข้อมูล</h4> </td></tr>`
                );
            }
            res.data.forEach((element, i) => {
                body_borrow_list.innerHTML +=
                    `
                        <tr>
                            <td class="text-center">${element.borrow_bill}</td>
                            <td class="text-center">${element.debtor_name}</td>
                            <td class="text-center">${element.objective_name}</td>
                            <td class="text-center">${
                                element.borrow_detail == null ? " - " : element.borrow_detail
                            }</td>
                            <td class="text-center">${FormatToThaiDate(element.deadlineDate)}</td>
                            <td class="text-center">${element.borrow_amount}</td>
                            <td class="text-center">
                            <button title="รายละเอียดรายการส่งใช้เงินยืม" class="btn btn-success" type="button" 
                                data-jsonRefund='${JSON.stringify(element)}'
                                onclick="DetailRefundModal(${element.borrow_id})"><i class="bx bx-detail"></i></button>\
                            <button type="button" class="btn btn-outline-danger" 
                                onclick ="DeleteBorrowReund(${element.borrow_id})"><i class="bx bxs-trash"></i></button>
                            </td>
                        </tr>
                        `;
            });
        })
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
            // console.log(res.data)
            const body_refund_detail = document.getElementById("body-refund_detail");

            body_refund_detail.innerHTML = "";
            if (res.data.length == 0) {
                return (body_refund_detail.innerHTML =
                    `<tr><td colspan="7" class="text-center"> <h4 style="margin:0">ยังไม่มีข้อมูล</h4> </td></tr>`
                );
            }

            let balance ;
            res.data.forEach((element, i) => {

                if ( i == 0 ) {
                    balance = element.refund_log_balance ;
                } else {
                    balance = balance - element.refund_log_amount ;
                }

                body_refund_detail.innerHTML +=
                    `
                    <tr>
                        <td class="text-center" style="font-weight: bold;">${i+1}</td>
                        <td style="font-weight: bold;">${FormatToThaiDate(element.Refund_log_date)}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_obj_type == "ใบสำคัญ" ? "✓" : "-"}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_obj_type == "เงินสด" ? "✓" : "-"}</td>
                        <td class="text-center" style="font-weight: bold;">${element.refund_log_amount == null ? "-" : element.refund_log_amount}</td>
                        <td class="text-center" style="font-weight: bold;">${balance.toLocaleString()}</td>
                        <th class="text-center" style="font-weight: bold;">${element.refund_log_bill == null ? "-" : element.refund_log_bill}</th>
                        ${ element.refund_log_amount == null 
                            ? `<th></th>` 
                            : `<th>
                                <button type="button" class="btn btn-outline-danger" 
                                        onclick ="deleteRefundLog(${element.borrow_id},${element.refund_id},${element.refund_log_id},${element.refund_log_amount})"><i class="bx bxs-trash"></i></button>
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
                            await getDataBorrowList(1).then(async () => writeTable(
                                "#table-borrowlist"))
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

    async function deleteRefundLog(borrow_id, refund_id , refund_log_id ,  refund_log_amount ) {

        let jsondata = {
            borrow_id : borrow_id ,
            refund_id: refund_id,
            refund_log_id: refund_log_id,
            refund_log_amount: refund_log_amount,
            BackupRefundLog: "BackupRefundLog"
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
                    console.log(res.data)
                    if (res.data == "success") {
                        Swal.fire({
                            position: 'top-center',
                            icon: 'success',
                            title: 'ลบรายการคืนเงินสำเร็จ',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(async () => {
                            await getDataBorrowList(1).then(async () => writeTable(
                                "#table-borrowlist"))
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