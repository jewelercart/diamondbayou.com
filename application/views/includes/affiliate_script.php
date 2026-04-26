<script src="<?php echo SITE_URL; ?>js/jquery-1.11.3.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  const steps = ["step1Form", "step2Form", "step3Form"];
  let currentStep = 0;

  function showStep(n) {
    steps.forEach((id, i) => {
      document.getElementById(id).style.display = i === n ? "block" : "none";
    });
    document.querySelectorAll(".step").forEach((el, i) => {
      el.classList.toggle("active", i === n);
    });
  }

  function validateStep(stepId) {
    const form = document.getElementById(stepId);
    let valid = true;

    form.querySelectorAll(".error").forEach(e => e.remove());

    form.querySelectorAll("[required]").forEach(input => {
      if (!input.value.trim()) {
        valid = false;
        addError(input, "This field is required.");
      }

      if (input.type === "email" && input.value) {
        if (!/^\S+@\S+\.\S+$/.test(input.value)) {
          valid = false;
          addError(input, "Enter a valid email address.");
        }
      }

      if (input.id === "password1" && input.value) {
        if (!/(?=.*[0-9])(?=.*[!@#$%^&*])/.test(input.value)) {
          valid = false;
          addError(input, "Password must include one digit and one symbol.");
        }
      }

      if (input.id === "emailAddress2") {
        const email = document.getElementById("emailAddress1").value;
        if (input.value !== email) {
          valid = false;
          addError(input, "Emails do not match.");
        }
      }

      if (input.id === "password2") {
        const pass = document.getElementById("password1").value;
        if (input.value !== pass) {
          valid = false;
          addError(input, "Passwords do not match.");
        }
      }
    });

    return valid;
  }

  function addError(input, msg) {
    const div = document.createElement("div");
    div.className = "error";
    div.textContent = msg;
    div.style.color = "red";
    div.style.fontSize = "13px";
    input.insertAdjacentElement("afterend", div);
  }

  document.querySelector("#step1Form button[type='submit']")
    .addEventListener("click", function (e) {
      e.preventDefault();
      if (validateStep("step1Form")) {
        currentStep = 1;
        showStep(currentStep);
      }
    });

  document.querySelector("#step2Form button[type='submit']")
    .addEventListener("click", function (e) {
      e.preventDefault();
      if (validateStep("step2Form")) {
        currentStep = 2;
        showStep(currentStep);
      }
    });

  document.querySelector("#step3Form button[type='submit']")
    .addEventListener("click", function (e) {
      e.preventDefault();
      if (validateStep("step3Form")) {
        // alert("Form successfully submitted!");
        $('.status-msg').remove();
        console.log(cardFormValidate());
        if(cardFormValidate()){
          var formData = $('form#p390').serialize();
          // console.log(formData);
          $.ajax({
            type:'POST',
            url:"<?php echo SITE_URL; ?>paypal/PayflowRecurring_process.php",
            dataType: "json",
            data:formData,
            beforeSend: function(){
              $("#cardSubmitBtn").prop('disabled', true);
              $("#cardSubmitBtn").val('Processing....');
            },
            success:function(data){
              if(data.status == 1){
                $('#paymentSection').html('<p class="status-msg success">The transaction was successful. Transaction ID: <span>'+data.responce+'</span>, Order ID: <span>'+data.orderID+'</span></p>');
                setTimeout(function(){
                  $("form#p390").submit();
                }, 10000);
              }else{
                $("#cardSubmitBtn").prop('disabled', false);
                $("#cardSubmitBtn").text('Proceed');
                $('#paymentSection').prepend('<p class="status-msg error">Transaction has been failed, please try again.</p>'+data.responce+'');
              }
            }
          });
        }
      }
    });

  document.getElementById("backToStep1").addEventListener("click", () => {
    currentStep = 0;
    showStep(currentStep);
  });

  document.getElementById("backToStep2").addEventListener("click", () => {
    currentStep = 1;
    showStep(currentStep);
  });

  showStep(0);
});
</script>
<script src="<?php echo SITE_URL; ?>js/creditCardValidator.js"></script>
<script>
/* Credit card validation code */
function cardFormValidate(){
  var cardValid = 0;
  // Card number validation
  $('#card_number').validateCreditCard(function(result) {
    var cardType = (result.card_type == null)?'':result.card_type.name;
    if(cardType == 'Visa'){
      var backPosition = result.valid?'2px -163px, 260px -87px':'2px -163px, 260px -61px';
    }else if(cardType == 'MasterCard'){
      var backPosition = result.valid?'2px -247px, 260px -87px':'2px -247px, 260px -61px';
    }else if(cardType == 'Maestro'){
      var backPosition = result.valid?'2px -289px, 260px -87px':'2px -289px, 260px -61px';
    }else if(cardType == 'Discover'){
      var backPosition = result.valid?'2px -331px, 260px -87px':'2px -331px, 260px -61px';
    }else if(cardType == 'Amex'){
      var backPosition = result.valid?'2px -121px, 260px -87px':'2px -121px, 260px -61px';
    }else{
      var backPosition = result.valid?'2px -121px, 260px -87px':'2px -121px, 260px -61px';
    }
    $('#card_number').css("background-position", backPosition);
    if(result.valid){
      $("#card_type").val(cardType);
      $("#card_number").removeClass('required');
      cardValid = 1;
    }else{
      $("#card_type").val('');
      $("#card_number").addClass('required');
      cardValid = 0;
    }
    // console.log(cardValid);
  });
    
  // Card details validation
  var cardName = $("#name_on_card").val();
  var expMonth = $("#expiry_month").val();
  var expYear = $("#expiry_year").val();
  var cvv = $("#cvv").val();
  var regName = /^[a-z ,.'-]+$/i;
  var regMonth = /^01|02|03|04|05|06|07|08|09|10|11|12$/;
  var regYear = /^2017|2018|2019|2020|2021|2022|2023|2024|2025|2026|2027|2028|2029|2030|2031$/;
  var regCVV = /^[0-9]{3,3}$/;
  if(cardValid == 0){
    $("#card_number").addClass('required');
    $("#card_number").focus();
    return false;
  }else if(!regMonth.test(expMonth)){
    $("#card_number").removeClass('required');
    $("#expiry_month").addClass('required');
    $("#expiry_month").focus();
    console.log('month invalid');
    return false;
  }else if(!regYear.test(expYear)){
    $("#card_number").removeClass('required');
    $("#expiry_month").removeClass('required');
    $("#expiry_year").addClass('required');
    $("#expiry_year").focus();
    console.log('year invalid');
    return false;
  }else if(!regCVV.test(cvv)){
    $("#card_number").removeClass('required');
    $("#expiry_month").removeClass('required');
    $("#expiry_year").removeClass('required');
    $("#cvv").addClass('required');
    $("#cvv").focus();
    console.log('cvv invalid');
    return false;
  }else if(!regName.test(cardName)){
    $("#card_number").removeClass('required');
    $("#expiry_month").removeClass('required');
    $("#expiry_year").removeClass('required');
    $("#cvv").removeClass('required');
    $("#name_on_card").addClass('required');
    $("#name_on_card").focus();
    console.log('name invalid');
    return false;
  }else{
    $("#card_number").removeClass('required');
    $("#expiry_month").removeClass('required');
    $("#expiry_year").removeClass('required');
    $("#cvv").removeClass('required');
    $("#name_on_card").removeClass('required');
    $('#cardSubmitBtn').prop('disabled', false);  
    return true;
  }
}

/* Submit card details and make payment */ 
$(document).ready(function(){
  $("input#card_number").keyup(function(){
    cardFormValidate();
  });
  $("input#expiry_month").keyup(function(){
    cardFormValidate();
  });
  $("input#expiry_year").keyup(function(){
    cardFormValidate();
  });
  $("input#cvv").keyup(function(){
    cardFormValidate();
  });
  $("input#name_on_card").keyup(function(){
    cardFormValidate();
  });

  // $("#cardSubmitBtn").on('click',function(){
  //   $('.status-msg').remove();
  //   if(cardFormValidate()){
  //     var formData = $('form#p390').serialize();
  //     $.ajax({
  //       type:'POST',
  //       url:"<?php echo SITE_URL; ?>paypal/PayflowRecurring_process.php",
  //       dataType: "json",
  //       data:formData,
  //       beforeSend: function(){
  //         $("#cardSubmitBtn").prop('disabled', true);
  //         $("#cardSubmitBtn").val('Processing....');
  //       },
  //       success:function(data){
  //         if(data.status == 1){
  //           $('#paymentSection').html('<p class="status-msg success">The transaction was successful. Transaction ID: <span>'+data.responce+'</span>, Order ID: <span>'+data.orderID+'</span></p>');
  //           setTimeout(function(){
  //             $("form#p390").submit();
  //           }, 10000);
  //         }else{
  //           $("#cardSubmitBtn").prop('disabled', false);
  //           $("#cardSubmitBtn").val('Proceed');
  //           $('#paymentSection').prepend('<p class="status-msg error">Transaction has been failed, please try again.</p>'+data.responce+'');
  //         }
  //       }
  //     });
  //   }
  // });
});
</script>