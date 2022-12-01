<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Seeder;
use PhpOffice\PhpSpreadsheet\Writer\Ods\Content;

class CoursesSeeder extends Seeder
{

  protected const VIDEO = 1;
  protected const IMAGE = 2;
  protected const COMPRESSED = 3;
  protected const PDF = 4;
  protected const ACTIVITY = 5;
  protected const READ = 6;

  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    $arr = [
      [
        "category_id" => 6,
        "subcategory_id" => 11,
        "language_id" => 1,
        "title" => "Nia School",
        "short_detail" => "Propósito del curso: comprender y conocer a fondo sobre la meta, misión, valores y propuesta educativa de Nia School para lograr aplicar y comunicar los principios de la escuela efectivamente.",
        "detail" => "Esta capacitación está formada por pasos que debes de estudiar y comprender plenamente para poder desempeñar tu puesto con éxito. Resultado final: poder comunicar efectivamente la meta, misión, valores y propuesta educativa de Nia School. Duración del curso: 7 horas aproximadamente.",
        "requirement" => "Formar parte del equipo de Nia School",
        " state_id" => "1",
        "preview_image" => "1613462561IMG_2297.jpg",
        "created_at" => "2020-09-10 00:49:06",
        "updated_at" => "2022-04-07 10:54:10",
        "user_id" => 14,
        "certificate" => 1,
        "chapters" => [
          [
            "course_id" => 12,
            "chapter_name" => "1. Introducción",
            "state_id" => 1,
            "position" => 1,
            'lessons' =>
            [
              [
                "chapter_id" => 20,
                "title" => "Tu meta y la de Nia School",
                "state_id" => 1,
                "position" => 1,
                "instructions" => "Lee la meta de Nia School",
                "content" => '<p class="MsoListParagraphCxSpFirst" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Cambria, serif; text-indent: -18pt;"><span lang="ES-TRAD" style="font-size: 10pt; font-family: \'Objektiv Mk1\', sans-serif;">&ldquo;Darle las herramientas </span><span lang="ES-TRAD" style="font-size: 10pt; font-family: \'Objektiv Mk1\', sans-serif;">a los ni&ntilde;os para que puedan ser felices, logren sus</span></p>
                <p class="MsoListParagraphCxSpFirst" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Cambria, serif; text-indent: -18pt;"><span lang="ES-TRAD" style="font-size: 10pt; font-family: \'Objektiv Mk1\', sans-serif;">sue&ntilde;os e impacten positivamente a su mundo.&rdquo;</span></p>'
              ],
              [
                "chapter_id" => 20,
                "title" => "Tu meta y la de Nia School - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 2,
                "instructions" => "Responde con tus propias palabras.",
                "content" => 'a.	¿Cuál es tu meta dentro de Nia School y en la vida? 							
                b.	¿Qué te gustaría mejorar o cambiar en este mundo? 
                c.	¿Qué te gustaría dejarles a los niños?			
                d.	Vuelve a ver la meta de Nia compara tu meta con la de Nia y escribe si va en la misma dirección.'

              ],
              [
                "chapter_id" => 20,
                "title" => "Lectura de fragmento",
                "state_id" => 1,
                "type" => self::READ,
                "position" => 3,
                "instructions" => "Lee el siguiente fragmento.",
                "content" => "<p>&ldquo;Para que salga adelante el equipo, tus metas personales y las de Nia School&nbsp; deben estar alineadas. El prop&oacute;sito de Nia tambi&eacute;n es impulsar tu carrera profesional y ayudarte a cumplir tus sue&ntilde;os y metas dentro de Nia.&rdquo;</p>
                <p>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>"
              ],
              [
                "chapter_id" => 20,
                "title" => "TU CAPACITACIÓN EN NIA SCHOOL",
                "url" => "1600010061TU CAPACITACIÓN EN NIA SCHOOL.pdf",
                "type" => self::PDF,
                "state_id" => 1,
                "position" => 4,
                "instructions" => "Lee la referencia."
              ],
              [
                "chapter_id" => 20,
                "title" => "¿QUÉ ES UN REFERENCIA?",
                "url" => "1601072755¿QUE ES UN REFERENCIA_.pdf",
                "type" => self::PDF,
                "state_id" => 1,
                "position" => 5,
                "instructions" => "Lee la referencia.",
              ]
            ],
          ],
          [
            "course_id" => 12,
            "chapter_name" => "2. Nia School",
            "state_id" => "1",
            "position" => 2,
            'lessons' => [
              [
                "title" => "MISIÓN Y VALORES",
                "url" => "1600010102MISIÓN Y VALORES DE NIA SCHOOL.pdf",
                "state_id" => 1,
                "type" => "pdf",
                "position" => 6,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Misión y Valores - Ensayo",
                "state_id" => "1",
                "type" => self::ACTIVITY,
                "position" => 7,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Cómo puedo ayudar a cumplir la meta, el propósito, la promesa y los valores
                de Nia School dentro de mi puesto?'
              ],
              [
                "title" => "CAMBIANDO LA EDUCACIÓN",
                "url" => "1600010180CAMBIANDO LA EDUCACIÓN.pdf",
                "state_id" => 1,
                "type" => "pdf",
                "position" => 8,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Nuestra Propuesta de Solución - Ensayo 1",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 9,
                "instructions" => "Responde con tus propias palabras.",
                "content" => 'Explica cómo puedes tú cumplir:

                “Nuestra Propuesta de Solución” 		
                
                Educar con propósitos.
                Educar con retos.
                Educar con valores.
                Educar hacia la comprensión y la aplicación.
                Educar hacia la felicidad.
                                    '
              ],
              [
                "title" => "Nuestra Propuesta de Solución - Ensayo 2",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 10,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Cómo puedes impulsar a que se logre “Nuestro Resultado: Niños felices, responsables y autodidactas que pueden aplicar lo aprendido, que cumplen sus sueños e impactan positivamente a su grupo. Una sociedad educada, saludable, ética y progresando.”?
                '
              ],
              [
                "title" => "NUESTRA PROPUESTA  EDUCATIVA",
                "url" => "1600010245NUESTRA PROPUESTA EDUCATIVA.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 11,
                "instructions" => "Lee la referencia"
              ],
              [
                "title" => "MONTESSORI BILINGÜE",
                "url" => "1600010267MONTESSORI BILINGUE.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 12,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "El trabajo y la repetición - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 13,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Cuáles son los pasos dentro de Montessori que ayudan al niño a autoconstruirse a través del 
                trabajo y la repetición?
                                    '
              ],
              [
                "title" => "MOVIMIENTO INTELIGENTE",
                "url" => "1600010306MOVIMIENTO INTELIGENTE.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 14,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Movimiento Inteligente - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 15,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Porqué es importante utilizar el movimiento como parte integral e imprescindible de nuestro programa?'
              ],
              [
                "title" => "NIÑOS AUTODIDACTAS",
                "url" => "1600010373NIÑOS AUTODIDÁCTAS.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 16,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Niños Autodidactas - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 17,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Qué significa dominio total y cómo se lleva a cabo?'

              ],
              [
                "title" => "CONTACTO CON LA  NATURALEZA",
                "url" => "1600010407CONTACTO CON LA NATURALEZA.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 18,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "APRENDIZAJE SIGNIFICATIVO",
                "url" => "1600010429APREDIZAJE SIGNIFICATIVO.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 19,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "INTERACCIÓN CON LA  TECNOLOGÍA",
                "url" => "1600010452INTERACCIÓN CON LA TECNOLOGÍA.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 20,
                "instructions" => "Lee la referencia"
              ],
              [
                "title" => "Los últimos 3 pilares - Ensayo",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 21,
                "instructions" => "Responde con tus propias palabras."
              ],
              [
                "title" => "Los 6 Pilares - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 22,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Qué significa dominio total y cómo se lleva a cabo?'

              ],
              [
                "title" => "VALOR AGREGADO",
                "url" => "1642027900VALOR AGREGADO.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 23,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Valor Agregado - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 24,
                "instructions" => "Responde con tus propias palabras.",
                "content" => 'Explica cómo puedes contribuir tú para implementar exitosamente nuestro “Valor Agregado”:

                Calidad más alta.
                Aprendizaje personalizado.
                Desarrollo integral del niño.
                Comunidad Nia.'

              ],
              [
                "title" => "CURSO DE PRIMEROS AUXILIOS PARA NIÑOS",
                "url" => "1600010545CURSO DE PRIMEROS AUXILIOS PARA NIÑOS.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 25,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "SISMO O INCENDIO",
                "url" => "1600010567SISMO O INCENDIO.pdf",
                "state_id" => 1,
                "type" => self::PDF,
                "position" => 26,
                "instructions" => "Lee la referencia."
              ],
              [
                "title" => "Sismo o Incendio - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 27,
                "instructions" => "Responde con tus propias palabras.",
                "content" => '¿Qué significa dominio total y cómo se lleva a cabo?'

              ],
              [
                "title" => "Página web y Redes - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 28,
                "instructions" => "Escribe tus labores específicas en caso de que suceda un sismo o  incendio mientras tú estás en Nia."
              ]

            ]
          ],
          [
            "chapter_name" => "3. Terminación del curso",
            "state_id" => 1,
            "position" => 3,
            "lessons" => [
              [
                "title" => "Historia de Éxito- Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 29,
                "instructions" => "Responde con tus propias palabras.",
                "content" => "Escribe lo que aprendiste al hacer este curso y cómo lo puedes aplicar en tu puesto y en tu vida"

              ]
            ]
          ],
          [
            "chapter_name" => "Finalización",
            "state_id" => 1,
            "position" => 4,
            "lessons" => [
              [
                "title" => "El curso ha finalizado",
                "url" => "https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif",
                "state_id" => 1,
                "type" => self::IMAGE,
                "position" => 30,
                "instructions" => ''
              ]
            ]
          ]
        ],

      ],
      [
        "category_id" => 6,
        "subcategory_id" => 11,
        "language_id" => 1,
        "title" => "Curso opcional 1 - El Camino a la Felicidad",
        "short_detail" => "Conocer acerca de los valores morales que llevamos a cabo dentro de la escuela como Comunidad Nia.",
        "detail" => "Es un curso corto en el que aprenderás algunos principios morales por los que nos regimos dentro de Nia School",
        "requirement" => "Formar parte del staff de Nia School.",
        "state_id" => 1,
        "preview_image" => "1600659055noun_sun_748894.png",
        "instructor_id" => 14,
        "certificate" => 1,
        "chapters" => [
          [
            "chapter_name" => "1. Curso",
            "status" => 1,
            "position" => 1,
            "lessons" => [
              [
                "title" => "Ingresa a tu curso",
                "state_id" => 1,
                "type" => self::READ,
                "position" => 1,
                "content" => '<p class="MsoListParagraph" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Calibri, sans-serif; text-indent: -18pt;">1.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';">&nbsp;&nbsp;&nbsp;&nbsp; </span><span lang="ES">Entra a la p&aacute;gina: </span><span lang="ES-TRAD"><a href="https://www.elcaminoalafelicidad.mx/course/"><span lang="ES-TRAD" style="color: blue;">https://www.elcaminoalafelicidad.mx/course/</span></a></span>. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p><p class="MsoNormal" style="margin: 0cm 0cm 0.0001pt; font-size: 12pt; font-family: Calibri, sans-serif;">&nbsp;</p><p class="MsoListParagraphCxSpFirst" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Calibri, sans-serif; text-indent: -18pt;">2.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';">&nbsp;&nbsp;&nbsp;&nbsp; </span>Dale clic al bot&oacute;n de &ldquo;comienza tu curso gratuito en l&iacute;nea&rdquo;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p><p class="MsoListParagraphCxSpMiddle" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Calibri, sans-serif;">&nbsp;</p><p class="MsoListParagraphCxSpLast" style="margin: 0cm 0cm 0.0001pt 36pt; font-size: 12pt; font-family: Calibri, sans-serif; text-indent: -18pt;">3.<span style="font-variant-numeric: normal; font-variant-east-asian: normal; font-stretch: normal; font-size: 7pt; line-height: normal; font-family: \'Times New Roman\';">&nbsp;&nbsp;&nbsp;&nbsp; </span>Reg&iacute;strate y realiza tu curso en l&iacute;nea de principio a fin.&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>',
                "instructions" => "Sigue las instrucciones que se detallan a continuación"
              ],
            ]
          ],
          [
            "chapter_name" => "2. Terminación del curso",
            "state_id" => 1,
            "position" => 2,
            "lessons" => [
              [
                "title" => "Historia de Éxito - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 2,
                "instructions" => "Responde con tus propias palabras.",
                "content" => "Escribe lo que aprendiste del curso y lo que te gustaría  aplicar a tu puesto y en tu vida."
              ],
              [
                "title" => "Certificado",
                "state" => 1,
                "type" => self::ACTIVITY,
                "position" => 3,
                "instructions" => "Una vez que hayas completado tu curso sube la foto de tu certificado a la plataforma.",
                "content" => "Una vez que hayas completado tu curso sube la foto de tu certificado a la plataforma."

              ]
            ]
          ],
          [
            "chapter_name" => "Finalización",
            "status" => 1,
            "position" => 3,
            "lessons" => [
              [
                "title" => "El curso ha finalizado",
                "url" => "https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif",
                "status" => 1,
                "type" => self::IMAGE,
                "position" => 4
              ]
            ]
          ]

        ]
      ],
      [
        "category_id" => 6,
        "subcategory_id" => 11,
        "language_id" => 1,
        "title" => "Curso - Intelligens",
        "short_detail" => "Curso Intelligens",
        "detail" => "Ingresa a intelligensint.com para más información.",
        "requirement" => "Formar parte del staff de Nia School.",
        "state_id" => 1,
        "preview_image" => "1600659237noun_Book_1513020.png",
        "user_id" => "14",
        "certificate" => 1,
        "chapters" => [
          [
            "chapter_name" => "1. Curso",
            "state_id" => 1,
            "position" => 1,
            "lesson" => [
              [
                "title" => "Ingresa a tu curso",
                "state_id" => 1,
                "type" => self::READ,
                "position" => 1,
                "reading" => '<ol><li>Recibir&aacute;s un correo de parte de intelligens. Abre el correo y sigue las instrucciones.</li><li>Realiza tu curso de principio a fin.</li></ol>',
                "instructions" => "Sigue las instrucciones que se detallan a continuación."
              ],

            ]
          ],
          [
            "chapter_name" => "2. Terminación del curso",
            "state_id" => 1,
            "position" => 2,
            "lessons" => [

              [
                "title" => "Historia de Éxito - Ensayo",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 2,
                "instructions" => "Responde con tus propias palabras.",
                "content" => "Escribe lo que aprendiste del curso y lo que te gustaría  aplicar a tu puesto y en tu vida."
              ],
              [
                "title" => "Certificado",
                "state_id" => 1,
                "type" => self::ACTIVITY,
                "position" => 3,
                "instructions" => "Una vez que hayas completado tu curso sube la foto de tu certificado a la plataforma.",
                "content" => "Una vez que hayas completado tu curso sube la foto de tu certificado a la plataforma."
              ]

            ]
          ],
          [
            "chapter_name" => "Finalización",
            "state_id" => 1,
            "position" => 3,
            "Lessons" => [
              [
                "title" => "El curso ha finalizado",
                "url" => "https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif",
                "type" => self::IMAGE,
                "position" => 4,
                "instructions" => ''
              ]
            ]
          ] 

        ]
      ],
      


    ];

    /* 

"chapters"



array:8 [▼
  "id" => 396
  "course_id" => "16"
  "chapter_name" => "Finalización"
  "short_number" => null
  "status" => "1"
  "created_at" => "2021-01-29 08:50:55"
  "updated_at" => "2021-01-29 08:50:55"
  "position" => 3
]
array:23 [▼
  "id" => 3899
  "course_id" => "16"
  "coursechapter_id" => "396"
  "title" => "El curso ha finalizado"
  "image" => null
  "zip" => null
  "pdf" => null
  "size" => null
  "url" => "https://media.giphy.com/media/26ufmAlKt4ne2JDnq/giphy.gif"
  "video" => null
  "duration" => null
  "status" => "1"
  "featured" => null
  "type" => "image"
  "preview_video" => null
  "preview_url" => null
  "preview_type" => null
  "date_time" => null
  "created_at" => "2021-01-29 08:50:55"
  "updated_at" => "2021-01-29 08:50:55"
  "position" => 4
  "reading" => null
  "instructions" => null
]
"endCourse"
 */
  }
}
