<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <style>
    @page {
      margin: 0;
    }

    * {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
    }

    body {
      color: #507DBE;
      font-size: 20px;
      font-family: 'DejaVu Sans', sans-serif;
    }

    .certificate-wrap {
      padding: 28px 48px 64px;
    }

    .font-40px {
      font-size: 40px;
    }

    .font-20px {
      font-size: 20px;
    }

    .text-center {
      text-align: center;
    }

    .mt-2 {
      margin-top: 1rem;
    }

    .mb-0 {
      margin-bottom: 0 !important;
    }

    .lineHg {
      line-height: 1.2;
    }

    .firmaLine {
      border-top: 2px solid #507DBE;
      width: 80%;
      margin: 0 auto;
    }

    .px-5 {
      padding-left: 50px;
      padding-right: 50px;
    }

    .py-40 {
      padding-top: 40px;
      padding-bottom: 40px;
    }

    .py-20 {
      padding-top: 20px;
      padding-bottom: 20px;
    }

    .pb-20 {
      padding-bottom: 20px;
    }

    .hgFirma {
      height: 45px;
    }

    /* Franja inferior pegada al borde de la hoja (DomPDF) */
    .certificate-footer-bar {
      position: fixed;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 50px;
      border-collapse: collapse;
      table-layout: fixed;
      margin: 0;
      padding: 0;
    }

    .certificate-footer-bar td {
      height: 50px;
      padding: 0;
      margin: 0;
      border: none;
      vertical-align: top;
    }

    .certificate-footer-bar .stripe-green {
      width: 20%;
      background: #A5D281;
    }

    .certificate-footer-bar .stripe-blue {
      width: 80%;
      background: #4978BC;
    }
  </style>
</head>
<body>
@php
  $logoCandidates = [
      public_path('images/logo/logo-nia.png'),
      public_path('images/Logo_png_chico-02.png'),
      public_path('images/logo.svg'),
  ];
  $logoSrc = '';
  foreach ($logoCandidates as $logoPath) {
      if (is_readable($logoPath)) {
          $raw = file_get_contents($logoPath);
          $ext = strtolower(pathinfo($logoPath, PATHINFO_EXTENSION));
          if ($ext === 'svg') {
              $logoSrc = 'data:image/svg+xml;base64,' . base64_encode($raw);
          } else {
              $mime = $ext === 'png' ? 'image/png' : 'image/jpeg';
              $logoSrc = 'data:' . $mime . ';base64,' . base64_encode($raw);
          }
          break;
      }
  }
  $firmaSrc = '';
  if (!empty($image) && is_string($image) && is_readable($image)) {
      $firmaSrc = 'data:image/png;base64,' . base64_encode(file_get_contents($image));
  }
@endphp
  <div class="certificate-wrap">
    <table width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
          <td>
            @if ($logoSrc !== '')
              <img src="{{ $logoSrc }}" style="width:100%; max-width:250px; height:auto;" alt="">
            @endif
          </td>
        </tr>
        <tr>
          <td class="text-center">
            La División de Calidad y el Departamento de Certificación de <strong>Nia School</strong>
            <br> certifica que:
          </td>
        </tr>
        <tr>
          <td class="text-center font-40px">
            <div class="py-40">
              <strong>{{ $nameUser }}</strong>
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
    <table class="mt-2" width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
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
              <p class="mb-0">&nbsp;</p>
            </div>
          </td>
          <td width="50%">
            <div class="text-center lineHg">
              <div class="hgFirma">
                @if ($firmaSrc !== '')
                  <img src="{{ $firmaSrc }}" style="width: 100%; max-width:250px; height:auto;" alt="">
                @endif
              </div>
              <p class="firmaLine mb-0 px-5">Coordinador de Certificación</p>
              <p class="mb-0"><strong>Jaquelin Kalach</strong></p>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
    <table width="100%" cellspacing="0" cellpadding="0">
      <tbody>
        <tr>
          <td colspan="2">
            <p class="mb-0 text-center pb-20">
              Cert- No.{{ $certificate->id }}
            </p>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <table class="certificate-footer-bar" cellspacing="0" cellpadding="0">
    <tr>
      <td class="stripe-green"></td>
      <td class="stripe-blue"></td>
    </tr>
  </table>
</body>
</html>
