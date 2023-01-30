<!DOCTYPE html>
<html lang="en">
<head>
<link href="{{ url('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css"/> <!-- bootstrap css -->
</head>
<body>
  <section id="cirtificate" class="course-cirtificate">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="logo-certificate" >
                    <img src="https://niacursos.789.com.mx/images/default/Logo_png_chico-02.png" style="width:25%; rigth:30%; " alt="logo">
                </div>
                <div class="heading-certificate">                        
                            <p style="font-size: 22px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;margin-left:13%;margin-right:10%;">La División de Calidad y el Departamento de Certificación de  <strong>Nia School</strong> certifica que: 
                            </p>
                </div>
                <div class="body-certifcate" style="text-align:center;">
                            <span style="font-size: 40px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;"> <strong>{{ $nameUser }} </strong> </span> 
                            <br>                            
                            <p style="font-size:21px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;"> ha completado y logrado de forma satisfactoria los requerimientos necesarios y se le otorga el certificado de: </p>
                            <span style="font-size:28px;text-align:center;color: #4978BC;font-family:'Mulish', sans-serif;margin-left: 5%; margin-right: 5%;"> <strong>{{ $title }}</strong> <br></span>          
                </div>
                <div class="footer-certificate" style="text-align:center;">
                            <div class="row" style="margin-top:15%">
    
                                <div class="col-4" style="margin-top: 39px; right: 20%;"> 
                                     <span style="right:40%;">{{date('d-m-Y', strtotime($date_certificate))}}</span>
                                     <p style="border-top:2px solid #507DBE;color: #507DBE;">Fecha</p>
                                </div>
                                <div class="col-4" style="left:60%"> 
                                      <img src="{{$image}}" class="img-fluid" style="width: 45%;" alt="firma">
                                      <p style="border-top:2px solid #507DBE;color:#507DBE;">Coordinador de Certificación</p>  
                                      <p style="color: #507DBE;"><strong>Jaquelin Kalach</strong></p>
                                </div>  
                            </div> 
                            <div style="padding-top:5%;">
                                <p class="col-12" style="color:#507DBE;"> Cert- No.{{$certificate->id}}  
                                </p>
                             </div>                                      
                            <div class="row"> 
                              <div class="col-3" style="background: #A5D281; height:50px;right: 10%;"></div>
                              <div class="col-9" style="background:#4978BC; height:50px;left:20%;"></div>                  
                            </div> 
                            
                          
                </div>    

            </div>
        </div>  
         
    </div>
  </section>

</body>
</html> 





