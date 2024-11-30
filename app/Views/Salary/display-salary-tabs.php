<style>
    #showemp {
        margin-top: 15px; /* Add space between the radio buttons and the search box */
    }

    .tabcontent {
        display: none;
    }

    .tabcontent.active {
        display: block;
    }

    .tablinks.active {
        background-color: #ccc; /* Change tab button color when active */
    }
</style>

<div class="row" style="padding-bottom:100px">
    <div class="twelve" id="margin1">
        <div class="tab">
            <button id="t1" class="tablinks active" onclick="openTab(event, 'tab1')">Pay Slip</button>
            <button id="t2" class="tablinks" onclick="openTab(event, 'tab2')">Salary Summary</button>
            <button id="t3" class="tablinks" onclick="openTab(event, 'tab3')">Email Payslip</button>
            <button id="t4" class="tablinks" onclick="openTab(event, 'tab4')">Export</button>
            <button id="t5" class="tablinks" onclick="openTab(event, 'tab5')">Wage Register</button>
            <button id="t6" class="tablinks" onclick="openTab(event, 'tab6')">Bank Excel</button>
        </div>

        <!--################### TAB 1 ####################-->
        <div id="tab1" class="tabcontent active">
            <form name="inempfr" method="post">
                <h3>Payslip</h3>
                <div class="row">
                    <div class="col-md-4 form-control" style="padding-bottom:20px">
                        <div style="display: flex; align-items: center; margin-right: 20px;">
                            <label style="margin-right: 10px;">
                                <input type="radio" name="month" value="all" onclick="changeemp(this.value);" checked> All
                            </label>
                            <label style="margin-right: 10px;" >
                                <input type="radio" name="month" value="random" onclick="changeemp(this.value);"> Random
                            </label>
                        </div>
                    </div>
                    <br><br>
                    <div class="col-md-4 padd0">
                        <div id="showemp" class="hidecontent">
                            <input type="text" name="name" id="name" onkeyup="serachemp(this.value);" autocomplete="off" placeholder="Enter Employee Name" class="textclass">
                            <div id="searching" style="z-index: 10000; position: absolute; width: 100%; border: 1px solid rgba(151, 151, 151, 0.97); display: none; background-color: #FFFFFF;"></div>
                            <input type="hidden" name="empid" id="empid" value="">
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!--################### TAB 2 ####################-->
        <div id="tab2" class="tabcontent">
            <h3>Income</h3>
            <div>
                <form id="incomeForm" method="post">
                    <div id="margin1">
                        <div class="row">
                            <div class="col-md-4 btnAdj">
                                               <label class="form-label"></label>
                                                <button type="submit" id="save_btn" class="btn btn-primary">Save</button>
                                               </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Function to open tabs and display the corresponding content
    function openTab(evt, tabName) {
        // Hide all tabs
        var tabcontent = document.getElementsByClassName("tabcontent");
        for (var i = 0; i < tabcontent.length; i++) {
            tabcontent[i].classList.remove("active");
        }

        // Remove active class from all tab buttons
        var tablinks = document.getElementsByClassName("tablinks");
        for (var i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }

        // Show the clicked tab and set the button to active
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }

    function changeemp(type) {
        if (type === "all") {
            document.getElementById('showemp').classList.add('hidecontent');
            serachemp(''); // Fetch all employees
        } else if (type === "random") {
            document.getElementById('showemp').classList.remove('hidecontent');
        }
    }

    function serachemp(name) {
        const type = document.querySelector('input[name="month"]:checked').value;

        $.ajax({
            url: "displayemp",
            method: "POST",
            data: { type: type, name: name },
            success: function (response) {
                $("#searching").html(response).show();
            },
            error: function () {
                alert("An error occurred while fetching employees.");
            }
        });
    }
</script>
