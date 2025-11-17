<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Razorpay Payment Integration</h2>
    <input type="number" id="amount" placeholder="Enter Amount">
    <button id="pay-btn">Pay with Razorpay</button>

    <script>
        document.getElementById("pay-btn").onclick = function () {
            alert('Mayur');
            let amount = document.getElementById("amount").value;

            fetch('/create-order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount: amount })
            })
            .then(response => response.json())
            .then(data => {
                let options = {
                    "key": data.razorpay_key,
                    "amount": data.amount * 100, 
                    "currency": "INR",
                    "order_id": data.order_id,
                    "handler": function (response) {
                        fetch('/payment-success', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            alert("Payment Successful! Payment ID: " + data.payment_id);
                        })
                        .catch(error => {
                            alert("Payment Failed!");
                        });
                    }
                };
                let rzp = new Razorpay(options);
                rzp.open();
            })
            .catch(error => console.error('Error:', error));
        };
    </script>
</body>
</html>
