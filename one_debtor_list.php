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
            <h1>เรียกดูรายการยืมรายบุคคล</h1>
            <nav>
                <ol class="breadcrumb" style="background-color: #fff;">
                    <li class="breadcrumb-item"><a href="dashboard">หน้าหลัก</a></li>
                    <li class="breadcrumb-item active">เรียกดูรายการยืมรายบุคคล</li>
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
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input type="text" class="form-control" placeholder="กรอกชื่อ-สกุลลูกหนี้"
                                                id="debtor_name">
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-outline-success"
                                                onclick="SearchDebtor().then(getYear_budgetYear())">ค้นหา</button>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-md-3" id="budget_show">
                                            <select onchange="ChangeYeaer()" id="BudgetYear_select"
                                                name="BudgetYear_select" class="form-select BudgetYear_select">
                                                <option selected value="0">ปีงบประมาณทั้งหมด</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="PDF_show">
                                            <button type="button" class="btn btn-outline-warning"
                                                onclick="Export_PDF()">
                                                Export PDF
                                            </button>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped verticle-middle display"
                                            style="width:100%" id="table-borrowlist">
                                            <thead class="bg-secondary">
                                                <tr class="bg-secondary">
                                                    <th rowspan="2" class="text-center" style="color:#fff">ชื่อ-สกุล
                                                    </th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">เลขที่ใบยืม
                                                    </th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">วัน/เดือน/ปี
                                                    </th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">รายการ</th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">จำนวนยืม</th>
                                                    <th colspan="2" class="text-center" style="color:#fff">
                                                        เคลียร์เงินยืม</th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">คงค้าง</th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">ดอกเบี้ย</th>
                                                    <th rowspan="2" class="text-center" style="color:#fff">ครบกำหนด</th>
                                                </tr>
                                                <tr class="bg-secondary">
                                                    <th class="text-center" style="color:#fff;width: 10%;">ใบสำคัญ</th>
                                                    <th class="text-center" style="color:#fff;width: 10%;">เงินสด</th>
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
        </div>
        <!-- #/ container -->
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

        hide_budget_year();
        hide_PDF();

    }); //end ready function

    function hide_budget_year() {
        document.getElementById("budget_show").style.visibility = "hidden";
    }

    function hide_PDF() {
        document.getElementById("PDF_show").style.visibility = "hidden";
    }



    async function getYear_budgetYear(budget_id, budget_year) {
        const url =
            "./controller/BudgetYearController.php?getYear_budgetYear=1";
        let budgetYearData;
        await axios.get(url).then(function(res) {
            budgetYearData = res.data;

        }).catch((err) => console.log(err))

        BodyBudgetYear = document.getElementById("BudgetYear_select");

        BodyBudgetYear.innerHTML = "";
        BodyBudgetYear.innerHTML = `
            <option value = "0" >ปีงบประมาณทั้งหมด</option>
        `

        budgetYearData.forEach((element, index) => {
            BodyBudgetYear.innerHTML += `
            <option value = "${element.budget_id}"> ${element.budget_year} </option>
        `
        });

    }

    async function ChangeYeaer() {
        SearchDebtor();
        let BodyBudgetYear = document.getElementById("BudgetYear_select");

    }

    async function SearchDebtor() {


        let debtor_name = document.getElementById("debtor_name").value;
        let budget_id = document.getElementById("BudgetYear_select").value;

        if (debtor_name == "") {
            document.getElementById("debtor_name").focus();
            document.getElementById("budget_show").style.visibility = "hidden";
            Swal.fire({
                position: 'top-center',
                icon: 'info',
                title: 'กรุณากรอกชื่อ-สกุลลูกหนี้',
                showConfirmButton: false,
                timer: 1500
            });
            return;
        }

        const jsondata = {
            "debtor_name": debtor_name,
            "budget_id": budget_id,
            "SearchBorrowlistByName": true,
        }

        const url = "./controller/ReportController.php";

        await axios({
            method: 'post',
            url: url,
            data: jsondata,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
        }).then((res) => {
            if (res.data.length >= 1) {

                document.getElementById("budget_show").style.visibility = "visible";
                document.getElementById("PDF_show").style.visibility = "visible";

                const body_borrow_list = document.getElementById("body-borrow_list");

                body_borrow_list.innerHTML = "";

                if (res.data.length == 0) {
                    return (body_borrow_list.innerHTML =
                        `<tr><td colspan="10" class="text-center"> <h6 style="margin:0">ไม่พบข้อมูล</h6> </td></tr>`
                    );
                }

                let check_borrow_bill = "";
                let bill_borrow_check = "";

                let check_debp_name = "";
                let debp_name_check = "";

                let check_obj_name = "";
                let debp_obj_check = "";

                let balance ;
                res.data.forEach((element, i) => {

                    if (check_borrow_bill == element.borrow_bill) {
                        bill_borrow_check = ""
                    } else {
                        bill_borrow_check = element.borrow_bill
                        check_borrow_bill = element.borrow_bill
                    }

                    if (check_debp_name == element.debtor_name) {
                        debp_name_check = ""
                    } else {
                        check_debp_name = element.debtor_name
                        debp_name_check = element.debtor_name
                    }

                    if (check_obj_name == element.Borrow_detail) {
                        debp_obj_check = ""
                    } else {
                        check_obj_name = element.Borrow_detail
                        debp_obj_check = element.Borrow_detail
                    }

                    // if ( i == 0 ) {
                    //     balance = element.refund_log_balance ;
                    // } else {
                    //     balance = balance - element.refund_log_amount ;
                    // }

                    body_borrow_list.innerHTML +=
                        `
                            <tr>
                                <td class="text-center">${debp_name_check}</td>
                                <td class="text-center">${bill_borrow_check}</td>
                                <td class="text-center">${FormatToThaiDate(element.Refund_log_date)}</td>
                                <td class="text-center">${
                                    debp_obj_check
                                }</td>
                                <td class="text-center">${parseInt(element.borrow_amount).toLocaleString()}</td>
                                <td class="text-center">${
                                    element.refund_log_obj_type == 'ใบสำคัญ' ? parseInt(element.refund_log_amount).toLocaleString() : " - "
                                }</td>
                                <td class="text-center">${
                                    element.refund_log_obj_type == 'เงินสด' ? parseInt(element.refund_log_amount).toLocaleString() : " - "
                                }</td>
                                <td class="text-center">${element.refund_log_balance.toLocaleString()}</td>
                                <td class="text-center"> - </td>
                                <td class="text-center"> ${FormatToThaiDate(element.deadline_date)} </td>
                                
                            </tr>
                            `;
                });
            } else {

                const body_borrow_list = document.getElementById("body-borrow_list");

                body_borrow_list.innerHTML =
                    `<tr><td colspan="10" class="text-center"> <h6 style="margin:0">ไม่พบข้อมูล</h6> </td></tr>`;
                document.getElementById("PDF_show").style.visibility = "hidden";

            }
        })

    }

    async function Export_PDF() {

        let debtor_name = document.getElementById("debtor_name").value;
        let budget_id = document.getElementById("BudgetYear_select").value;

        window.open(
            "./PDF/รายงานรายบุคคล.php?debtor_name=" +
            debtor_name + "&budget_id=" + budget_id + "&Export_PDF=true",
            '_blank'
        );
    }
    </script>
</body>

</html>