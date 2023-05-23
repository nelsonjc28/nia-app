<!DOCTYPE html>

<style>
  body {
    color: #507DBE;
    font-size: 20px;
    font-family: 'Mulish', sans-serif
  }

  .font-40px {
    font-size: 40px
  }

  .font-20px {
    font-size: 20px
  }

  .text-center {
    text-align: center
  }

  .mt-2 {
    margin-top: 1rem;
  }

  .mb-0 {
    margin-bottom: 0 !important
  }

  .lineHg {
    line-height: 1.2;
  }

  .firmaLine {
    border-top: 2px solid #507DBE;
    width: 80%;
    margin: 0 auto
  }


  .px-5 {
    padding-left: 50px;
    padding-right: 50px
  }
  .py-40 {
    padding-top: 40px;
    padding-bottom: 40px
  }

  .py-20 {
    padding-top: 20px;
    padding-bottom: 20px
  }

  .pb-20 {
    padding-bottom: 20px
  }

  .hgFirma {
    height: 45px;
  }
</style>
<html lang="en">

<body>
  <section id="cirtificate" class="course-cirtificate">
    <table width="100%">
      <tbody>
        <tr>
          <td scope="row">
            <img src="https://niacursos.789.com.mx/images/default/Logo_png_chico-02.png"
              style="width:100%; max-width:250px; " alt="logo">
          </td>
        </tr>
        <tr>
          <td scope="row" class="text-center">
            La División de Calidad y el Departamento de Certificación de <strong>Nia School</strong>
            <br> certifica que:
          </td>
        </tr>
        <tr>
          <td class="text-center font-40px">
            <div class="py-40">
              <strong>{{ $nameUser }} </strong>

            </div>
          </td>
        </tr>
        <tr>
          <td class="text-center font-20px">
            ha completado y logrado de forma satisfactoria los requerimientos necesarios y se le otorga el certificado
            de:
          </td>
        </tr>
      </tbody>
    </table>
    <br>
    <table class="mt-2" width="100%">
      <tbody>
        <tr width="100%">
          <td colspan="2" class="text-center font-20px py-20">
            <strong>{{ $title }}</strong>
          </td>
        </tr>
        <tr>
          <td width="50%">
            <div class="text-center lineHg">
              <div class="hgFirma">
                <span>{{ date('d-m-Y', strtotime($date_certificate)) }}</span>

              </div>
              <p class="firmaLine mb-0 px-5">Fecha</p>
              <p class=" mb-0">&nbsp;</p>

            </div>
          </td>
          <td width="50%">
            <div class="text-center lineHg">
              <div class="hgFirma">
                <img src="{{ $image }}" style="width: 100%; max-width:250px" alt="firma">
              </div>
              <p class="firmaLine mb-0 px-5">Coordinador de Certificación</p>
              <p class="mb-0"><strong>Jaquelin Kalach</strong></p>
            </div>
          </td>

        </tr>
      </tbody>
    </table>
    <table width="100%">
      <tbody>
        <tr>
          <td colspan="2">
            <p class="mb-0 text-center pb-20">
              Cert- No.{{ $certificate->id }}
            </p>
          </td>
        </tr>
        <tr>
          <td width="20%" style="background: #A5D281; height:50px;"></td>
          <td width="80%" style="background:#4978BC; height:50px"></td>
        </tr>
      </tbody>
    </table>
    {{-- <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="logo-certificate">

          </div>
          <div class="heading-certificate">
            <p style="font-size: 22px;text-align:center;color: #507DBE;;margin-left:13%;margin-right:10%;">
              La División de Calidad y el Departamento de Certificación de <strong>Nia School</strong> certifica que:
            </p>
          </div>
          <div class="body-certifcate" style="text-align:center;">
            <span style="font-size: 40px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;">
              <strong>{{ $nameUser }} </strong> </span>
            <br>
            <p style="font-size:21px;text-align:center;color: #507DBE;font-family:'Mulish', sans-serif;"> ha completado
              y logrado de forma satisfactoria los requerimientos necesarios y se le otorga el certificado de: </p>
            <span
              style="font-size:28px;text-align:center;color: #4978BC;font-family:'Mulish', sans-serif;margin-left: 5%; margin-right: 5%;">
              <strong>{{ $title }}</strong> <br></span>
          </div>
          <div class="footer-certificate" style="text-align:center;">
            <div class="row" style="margin-top:15%">

              <div class="col-4" style="margin-top: 39px; right: 20%;">
                <span style="right:40%;">{{ date('d-m-Y', strtotime($date_certificate)) }}</span>
                <p style="border-top:2px solid #507DBE;color: #507DBE;">Fecha</p>
              </div>
              <div class="col-4" style="left:60%">
                <img src="{{ $image }}" class="img-fluid" style="width: 45%;" alt="firma">
                <p style="border-top:2px solid #507DBE;color:#507DBE;">Coordinador de Certificación</p>
                <p style="color: #507DBE;"><strong>Jaquelin Kalach</strong></p>
              </div>
            </div>
            <div style="padding-top:5%;">
              <p class="col-12" style="color:#507DBE;"> Cert- No.{{ $certificate->id }}
              </p>
            </div>
            <div class="row">
              <div class="col-3" style="background: #A5D281; height:50px;right: 10%;"></div>
              <div class="col-9" style="background:#4978BC; height:50px;left:20%;"></div>
            </div>
          </div>
        </div>
      </div>
    </div> --}}
  </section>
</body>

</html>
