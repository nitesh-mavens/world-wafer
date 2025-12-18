$(function(){
    jQuery.validator.addMethod("domain",function(value,element){
               var str = $("#email").val();
               str = str.split('@').slice(1);
               var allowedDomains = ['us.tel.com','tel.com','teqmavens.com'];
               if($.inArray(str[0], allowedDomains) == "-1")
               {
                   return false;

               }
               else
               {
                   return true;
               }
     },"Please enter a email under these domains('us.tel.com','tel.com','teqmavens.com')");

     jQuery.validator.addMethod("domain1",function(value,element){
        var str = $.trim($(".alternate_email").val());
        if(str!=''){
            str = str.split('@').slice(1);
            var allowedDomains = ['us.tel.com','tel.com','teqmavens.com'];
            if($.inArray(str[0], allowedDomains) == "-1")
            {
                return false;

            }
            else
            {
                return true;
            }
        }else{
            return true;
        }
        
},"Please enter a email under these domains('us.tel.com','tel.com','teqmavens.com')");

     jQuery.validator.addMethod("phoneno", function(phone_number, element) {
               phone_number = phone_number.replace(/\s+/g, "");
               return this.optional(element) || phone_number.length > 9 && 
               phone_number.match(/^((\+[1-9]{1,4}[ \-]*)|(\([0-9]{2,3}\)[ \-]*)|([0-9]{2,4})[ \-]*)*?[0-9]{3,4}?[ \-]*[0-9]{3,4}?$/);
     }, "<br />Please specify a valid phone number");
     
     jQuery.validator.addMethod(
            "validate_hostname",
            function (value, element) {
              //  return value.match(/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/);
                return value.match(/^(([a-zA-Z0-9]|[a-zA-Z0-9][a-zA-Z0-9\-]*[a-zA-Z0-9])\.)*([A-Za-z0-9]|[A-Za-z0-9][A-Za-z0-9\-]*[A-Za-z0-9])$/);
            },
            "Invalid host"
            );

   $("#phone").on("keyup", function() {
        //var str = $(this).val();
//        console.log(str);
       // str = str.replace(/\D/g,'');
        
        /* if(str == '81')
        {
            //console.log('Japan');
            $('#phone').mask("+99 (999) 999-9999").val(str).trigger('input');
        }else if(str == '82'){
//            console.log('Korea and south korea same code 82');
            $('#phone').mask("+99 (999) 999-9999").val(str).trigger('input');
        }else if(str == '32'){
//            console.log('Belgium 32');
            $('#phone').mask("+99 (999) 999-9999").val(str).trigger('input');
        }else if(str == '1'){
//            console.log('US');
            $('#phone').mask("+9 (999) 999-9999").val(str).trigger('input');
        }
//        $('#phone').val($(this).val()); */
  });
 
});