<?php

if (isset($_GET['accID'])) {

    ?>
    <html>

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css"
            integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

        <script src="jquery-3.6.4.min.js"></script>

        <style>
            #amount {
                padding: 13px;
                margin: 4px;
                border: 2px solid;
                border-color: #D5A021;
                text-align: center;
                font-size: 24px;
                font-weight: bold;
                color: #4B4237;
            }

            .label {
                color: #4B4237;
            }

            .container {
                border-radius: 10px;
                padding: 20px;
            }

            .light-text {
                color: #A49694;
            }

            .input {
                color: #4B4237;
            }

            .dim {
                color: #736B60;
                font-weight: 600;
            }
        </style>

    </head>

    <body style="background-color: #EDE7D9;">
        <div class="container" style="padding: 10px;">
            <div id="inputDiv" class="container"
                style="background-color: #FFFFFF;  margin-bottom: 15px; ">
                <span class="label">Cash In Value (&#8369)</span>
                <hr>
                <div class="row">
                    <a id="amount" class="col" onclick="value('100')">100</a>
                    <a id="amount" class="col" onclick="value('150')">150</a>
                    <a id="amount" class="col" onclick="value('200')">200</a>
                    <div class="w-100"></div>
                    <a id="amount" class="col" onclick="value('500')">500</a>
                    <a id="amount" class="col" onclick="value('750')">750</a>
                    <a id="amount" class="col" onclick="value('1000')">1000</a>
                    <div class="w-100"></div>
                    <a id="amount" class="col" onclick="value('2000')">2000</a>
                    <a id="amount" class="col" onclick="value('3000')">3000</a>
                    <a id="amount" class="col" onclick="value('5000')">5000</a>
                </div>
                <hr>
                <span class="label">Input Amount (&#8369)</span><br>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text input">&#8369</span>
                    </div>
                    <input type="number" id="amountInput" class="form-control input" aria-label="Amount (to the nearest Peso)"
                        oninput="changeInput()" max="999999">
                </div>
                <span id="error" class="light-text" style="font-size: 14px;">Amount should be not empty or below 100</span>
            </div>

            <div class="container" style="background-color: #FFFFFF;">
                <span class="label">Payment</span>
                <hr>
                <span class="light-text">Payment via PayMongo</span>
                <div class="row">
                    <span class="col label">Cash In</span>
                    <div class="col dim" style="text-align: right">
                        &#8369 <span id="cash">0</span>
                    </div>
                    <div class="w-100"></div>
                    <span class="col label">Total Payment</span>
                    <div class="col dim" style="text-align: right">
                        &#8369 <span id="total">0</span>
                    </div>
                </div>
            </div>
            <br>
            <button type="button" class="btn btn-lg btn-block" style="background-color: #D5A021; color: #FFFFFF; font-size: 15px; font-weight: 600;" onclick="checkout()">CASH
                IN</button>
        </div>
    </body>
    <script>
        var id;
        let chkobj;
        var accID = <?php echo "'".$_GET['accID']."'"; ?>;
        var cancelURL = 'https://jamora.leon.svdphs.ph/topup.php?accID=' + accID;

        $(document).ready(function () { document.getElementById('amountInput').value = ""; });

        function value(x) {
            document.getElementById('amountInput').value = x;
            document.getElementById('cash').innerHTML = x;
            document.getElementById('total').innerHTML = x;
        }

        function changeInput() {

            if (document.getElementById('amountInput').value.length > 10) {
                document.getElementById('amountInput').value = document.getElementById('amountInput').value.slice(0, 10);
            } else {
                if (document.getElementById('amountInput').value != "") {
                    document.getElementById('cash').innerHTML = document.getElementById('amountInput').value;
                    document.getElementById('total').innerHTML = document.getElementById('amountInput').value;
                } else {
                    document.getElementById('cash').innerHTML = "0";
                    document.getElementById('total').innerHTML = "0";
                }
            }
        }


        async function checkout() {
            var input = document.getElementById('amountInput').value;
            if (input != "" && input >= 100) {
                document.getElementById("amountInput").style.borderColor = null;
                document.getElementById("error").style.color = null;
                var successURL = 'https://jamora.leon.svdphs.ph/success.php?accID='+ accID +'&amount=' + input;

                input = input * 100;
                const options = {
                    method: 'POST',
                    headers: {
                        accept: 'application/json',
                        'Content-Type': 'application/json',
                        authorization: 'Basic c2tfdGVzdF9RRHR1ekZMWTFuSG9wV01WR3g0OG94NFY6'
                    },
                    body: JSON.stringify({
                        data: {
                            attributes: {
                                line_items: [{ currency: 'PHP', amount: input, name: 'Cash in', quantity: 1 }],
                                payment_method_types: ['gcash', 'paymaya'],
                                send_email_receipt: false,
                                show_description: true,
                                show_line_items: true,
                                description: 'Cash In for ShuttlePass',
                                cancel_url: cancelURL,
                                success_url: successURL
                            }
                        }
                    })
                };

                const res = await fetch('https://api.paymongo.com/v1/checkout_sessions', options);
                chkobj = await res.json();
                console.log(chkobj.data.id);
                console.log(chkobj.data.attributes.checkout_url);
                window.location.href = chkobj.data.attributes.checkout_url;
            } else {
                document.getElementById("amountInput").style.borderColor = "red";
                document.getElementById("error").style.color = "red";
            }
        }
    </script>

    </html>

    <?php

} else {
    echo 'Error: account ID not found, try logging in';
}

?>