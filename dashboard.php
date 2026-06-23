<?php include("component/checkSession.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("component/header.php"); ?>
    <title>Dashboard</title>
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
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb" style="background-color: #fff;">
                    <li class="breadcrumb-item"><a href="dashboard">หน้าหลัก</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-xxl-4 col-md-3">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <h5 class="card-title" style="font-weight: bold;">รายการยืมทั้งหมด<h5>
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <img src="assets/img/icon/list.png" alt=""
                                                style="width: 50px; height: 50px;">
                                        </div>
                                        <div class="ps-3">
                                            <h6 style="font-weight: bold;" id="AllBorrow_id"></h6>
                                        </div>
                                    </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-3">
                    <div class="card info-card sales-card">
                        <div class="card-body">
                            <a href="borrow_list.php">
                                <h5 class="card-title" style="font-weight: bold;">รายการยืมที่ส่งคืนเงินครบแล้ว<h5>
                            </a>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <img src="assets/img/icon/refund.png" alt="" style="width: 50px; height: 50px;">
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-weight: bold;" id="For_count_FullRefund"></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-3">
                    <div class="card info-card sales-card">
                        <div class="card-body"><a href="borrow.php">
                                <h5 class="card-title" style="font-weight: bold;">รายการยืมที่ยังส่งเงินไม่ครบ<h5>
                            </a>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <img src="assets/img/icon/to-do-list.png" alt="" style="width: 50px; height: 50px;">
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-weight: bold;" id="For_count_RefundNotYet"></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-3">
                    <div class="card info-card sales-card">
                        <div class="card-body"><a href="borrow.php">
                                <h5 class="card-title" style="font-weight: bold;">รายการหนี้ที่ใกล้ครบกำหนด<h5>
                            </a>
                            <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <img src="assets/img/icon/deadline.png" alt="" style="width: 50px; height: 50px;">
                                </div>
                                <div class="ps-3">
                                    <h6 style="font-weight: bold;" id="For_count_NearDeadline"></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <?php //include("component/footer.php"); 
    ?>
    <!-- End Footer -->

    <!-- ======= Script ======= -->
    <?php include("component/script.php"); ?>

    <script>
    $(document).ready(async function() {
        await getAllBorrow();
        await getCountFullRefund();
        await getCountRefundNotYet();
        await getCountNearDeadline();
    });

    async function getAllBorrow() {
        const url = "./controller/ReportController.php?getAllBorrow=1";
        let AllBorrowData;
        await axios.get(url).then(function(res) {
            AllBorrowData = res.data;
        }).catch((err) => console.log(err))

        const AllBorrow = document.getElementById("AllBorrow_id");

        if (AllBorrowData[0].count <= 0) {
            AllBorrow.innerHTML = 'ไม่มีรายการ'
        } else {
            AllBorrow.innerHTML = AllBorrowData[0].count + ' รายการ';
        }

    }

    async function getCountFullRefund() {
        const url = "./controller/ReportController.php?getCountFullRefund=1";
        let CountFullRefundData;
        await axios.get(url).then(function(res) {
            CountFullRefundData = res.data;
        }).catch((err) => console.log(err))


        const CountFullRefund = document.getElementById("For_count_FullRefund");

        if (CountFullRefundData[0].count <= 0) {
            CountFullRefund.innerHTML = 'ไม่มีรายการ'
        } else {
            CountFullRefund.innerHTML = CountFullRefundData[0].count + ' รายการ';
        }
    }


    async function getCountRefundNotYet() {
        const url = "./controller/ReportController.php?getCountRefundNotYet=1";
        let CountRefundNotYetData;
        await axios.get(url).then(function(res) {
            CountRefundNotYetData = res.data;
        }).catch((err) => console.log(err))


        const CountRefundNotYet = document.getElementById("For_count_RefundNotYet");

        if (CountRefundNotYetData[0].count <= 0) {
            CountRefundNotYet.innerHTML = 'ไม่มีรายการ'
        } else {
            CountRefundNotYet.innerHTML = CountRefundNotYetData[0].count + ' รายการ';
        }

    }

    async function getCountNearDeadline() {
        const url = "./controller/ReportController.php?getCountNearDeadline=1";
        let CountNearDeadlineData;
        await axios.get(url).then(function(res) {
            CountNearDeadlineData = res.data;
        }).catch((err) => console.log(err))

        const CountNearDeadline = document.getElementById("For_count_NearDeadline");

        if (CountNearDeadlineData[0].count <= 0) {
            CountNearDeadline.innerHTML = 'ไม่มีรายการ'
        } else {
            CountNearDeadline.innerHTML = CountNearDeadlineData[0].Count + ' รายการ';
        }
    }
    </script>

</body>

</html>