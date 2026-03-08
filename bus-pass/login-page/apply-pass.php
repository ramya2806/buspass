<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apply for a Bus Pass</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Modal styling */
    .modal {
      display: none; /* Hidden by default */
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5); /* Black with transparency */
    }
    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 20px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .close {
      font-size: 20px;
      cursor: pointer;
      font-weight: bold;
      color: #333;
    }
    .close:hover {
      color: red;
    }
    .modal h3 {
      margin-bottom: 20px;
    }
    .payment-option {
      margin: 10px 0;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      cursor: pointer;
      background-color: #f9f9f9;
      transition: background-color 0.3s ease;
    }
    .payment-option:hover {
      background-color: #eaeaea;
    }
  </style>
  <script>
    function calculateAmount() {
      const age = parseInt(document.getElementById('age').value) || 0;
      const passType = document.getElementById('passType').value;

      let baseAmount = 0;
      let concession = 0;

      // Determine base amount and concession based on age group
      if (age <= 18) {
        baseAmount = 500; // Students
        concession = 0.05; // 5% discount
      } else if (age > 18 && age <= 50) {
        baseAmount = 800; // Adults
        concession = 0.08; // 8% discount
      } else if (age > 50) {
        baseAmount = 600; // Senior citizens
        concession = 0.10; // 10% discount
      }

      // Calculate discounted base amount
      const discountedBaseAmount = baseAmount - baseAmount * concession;

      // Calculate total amount based on pass type
      let totalAmount = discountedBaseAmount;
      if (passType === 'Monthly') {
        totalAmount *= 1; // No change for monthly pass
      } else if (passType === 'Quarterly') {
        totalAmount *= 3; // 3x for quarterly pass
      } else if (passType === 'Yearly') {
        totalAmount *= 12; // 12x for yearly pass
      }

      // Display the calculated amount
      document.getElementById('amountDisplay').textContent = `₹${totalAmount.toFixed(2)}`;
      document.getElementById('amount').value = totalAmount.toFixed(2); // Hidden input value

      // Calculate discounted amounts for other options
      const monthlyDiscounted = discountedBaseAmount.toFixed(2);
      const quarterlyDiscounted = (discountedBaseAmount * 3).toFixed(2);
      const yearlyDiscounted = (discountedBaseAmount * 12).toFixed(2);

      // Display discounted prices
      document.getElementById('discountedMonthly').textContent = `₹${monthlyDiscounted}`;
      document.getElementById('discountedQuarterly').textContent = `₹${quarterlyDiscounted}`;
      document.getElementById('discountedYearly').textContent = `₹${yearlyDiscounted}`;
    }

    function payNow() {
      const amount = document.getElementById('amount').value;
      if (amount > 0) {
        document.getElementById('paymentModal').style.display = 'block';
      } else {
        alert('Please select valid options to calculate the amount before proceeding.');
      }
    }

    function closeModal() {
      document.getElementById('paymentModal').style.display = 'none';
    }

    function confirmPayment(option) {
      alert(`Payment via ${option} successful for ₹${document.getElementById('amount').value}!`);
      closeModal();
    }
  </script>
</head>
<body>
  <div class="apply-container">
    <h1>Apply for a New Bus Pass</h1>
    <form action="submit-pass.php" method="POST" class="apply-form" oninput="calculateAmount()" enctype="multipart/form-data">
      <div class="form-group">
        <label for="fullName">Full Name:</label>
        <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label for="age">Age:</label>
        <input type="number" id="age" name="age" placeholder="Enter your age" min="1" max="100" required>
      </div>

      <div class="form-group">
        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>
      <div class="form-group">
        <label for="proofType">Proof Type:</label>
        <select id="proofType" name="proofType" required>
          <option value="">Select Proof Type</option>
          <option value="Aadhar Card">Aadhar Card</option>
          <option value="Student ID">Student ID</option>
          <option value="Driving License">Driving License</option>
          <option value="Passport">Passport</option>
          <option value="Other">Other</option>
        </select>
      </div>

      <div class="form-group">
        <label for="proofUpload">Upload Proof:</label>
        <input type="file" id="proofUpload" name="proofUpload" accept=".jpg, .jpeg, .png, .pdf" required>
      </div>

      <div class="form-group">
        <label for="route">Route (From - To):</label>
        <input type="text" id="route" name="route" placeholder="Enter your travel route" required>
      </div>

      <div class="form-group">
        <label for="passType">Pass Type:</label>
        <select id="passType" name="passType" required>
          <option value="">Select Pass Type</option>
          <option value="Monthly">Monthly</option>
          <option value="Quarterly">Quarterly</option>
          <option value="Yearly">Yearly</option>
        </select>
      </div>

      <div class="form-group">
        <label for="fromDate">From Date:</label>
        <input type="date" id="fromDate" name="fromDate" required>
      </div>

      <div class="form-group">
        <label for="toDate">To Date:</label>
        <input type="date" id="toDate" name="toDate" required>
      </div>

      <!-- Amount Section -->
      <div class="form-group">
        <label>Calculated Amount:</label>
        <p id="amountDisplay">₹0.00</p>
        <input type="hidden" id="amount" name="amount" value="0.00">
      </div>

      <!-- Discounted Amounts Section -->
      <div class="form-group">
        <label>Discounted Amounts:</label>
        <ul>
          <li>Monthly: <span id="discountedMonthly">₹0.00</span></li>
          <li>Quarterly: <span id="discountedQuarterly">₹0.00</span></li>
          <li>Yearly: <span id="discountedYearly">₹0.00</span></li>
        </ul>
      </div>

      <!-- Status Field -->
      <div class="form-group">
        <label for="status">Status:</label>
        <select id="status" name="status" required>
          <option value="Pending">Pending</option>
          <option value="Approved">Approved</option>
          <option value="Denied">Denied</option>
        </select>
      </div>

      <!-- Buttons Section -->
      <div class="button-group">
        <button type="submit" class="btn">Submit Application</button>
        <button type="button" class="btn pay-now-btn" onclick="payNow()">Pay Now</button>
      </div>
    </form>
  </div>

  <!-- Modal for Payment Options -->
  <div id="paymentModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Payment Options</h3>
        <span class="close" onclick="closeModal()">&times;</span>
      </div>
      <div class="payment-option" onclick="confirmPayment('GPay')">Pay with GPay</div>
      <div class="payment-option" onclick="confirmPayment('PhonePe')">Pay with PhonePe</div>
      <div class="payment-option" onclick="confirmPayment('QR Code')">Scan QR Code</div>
    </div>
  </div>
</body>
</html>
