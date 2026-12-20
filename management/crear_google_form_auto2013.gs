/**
 * Generador automático del Google Form para Auto 2013 C.A. (Proyecto SIGA13)
 * Diseñado con lenguaje directo y práctico para Salman, María y el Jefe de Mecánica.
 * Crea el formulario en 11 secciones, vincula su hoja de respuestas en Google Sheets,
 * mueve ambos a la carpeta oficial de Drive y registra el enlace corto (forms.gle).
 */
function crearFormularioAuto2013() {
  var TARGET_FOLDER_ID = '1DKFgQqAWDyHMS-1ROfCOuWT0BMl6_ajE';

  var form = FormApp.create('Levantamiento Operativo — Auto 2013 C.A. (Taller y Repuestos)');
  form.setTitle('Levantamiento Operativo — Auto 2013 C.A.');
  form.setDescription(
    '¡Hola Salman, María y equipo de Auto 2013 C.A.!\n\n' +
    'Este formulario rápido recoge los detalles de cómo trabajan día a día en la tienda y en el taller, ' +
    'para que el nuevo sistema SIGA13 se adapte 100% a la forma real en que operan (órdenes, fichas, inventario, ' +
    'Treinta, Cashea, comisiones y reportes).\n\n' +
    '• No repetimos lo que ya nos respondieron por WhatsApp (los 5 trabajadores, servicios, exclusión de accesorios/pintura y uso de fichas).\n' +
    '• Solo la primera pregunta es obligatoria; si en alguna no tienen el dato exacto a la mano, pueden dejarla en blanco o poner un estimado.\n' +
    '• Pueden editar sus respuestas después de enviarlo si necesitan agregar algo.'
  );
  form.setProgressBar(true);
  form.setAllowResponseEdits(true);
  form.setCollectEmail(false);
  form.setConfirmationMessage(
    '¡Muchas gracias por su tiempo, equipo de Auto 2013 C.A.! Sus respuestas ya quedaron guardadas.\n\n' +
    'Si tienen a la mano una foto de muestra de una ficha de vehículo, una nota de entrega o el logo en buena calidad, ' +
    'pueden enviárnosla directamente por WhatsApp cuando gusten.'
  );

  // =========================================================================
  // INICIO — IDENTIFICACIÓN DEL ENCUESTADO
  // =========================================================================
  form.addMultipleChoiceItem()
    .setTitle('¿Quién está llenando este formulario?')
    .setChoiceValues([
      'Salman (Administración y Ventas)',
      'María (Administración y Ventas)',
      'Jefe de mecánica',
      'Entre varios del equipo'
    ])
    .showOtherOption(true)
    .setRequired(true);

  form.addDateItem()
    .setTitle('Fecha de llenado')
    .setIncludesYear(true);

  // =========================================================================
  // SECCIÓN 1 — HISTORIA, IDENTIDAD Y REDES / FLYERS
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('1. Historia, Identidad y Redes Sociales')
    .setHelpText('Ya tenemos confirmado: Auto 2013 C.A. (RIF J-40248906-4), Calle 40 entre Carreras 17 y 18 frente a Distribuidora Bara Licor, horario Lun–Sáb 8:00 a. m. a 5:00 p. m., WhatsApp 0414-5614508.');

  form.addMultipleChoiceItem()
    .setTitle('1.1 ¿En qué año comenzó a funcionar Auto 2013 C.A.?')
    .setChoiceValues(['En 2013', 'En otro año'])
    .showOtherOption(true);

  form.addMultipleChoiceItem()
    .setTitle('1.2 ¿Tuvieron una sede anterior en el año 2016 (por ejemplo, en la Carrera 35 con Av. Carabobo) antes de estar en la Calle 40?')
    .setChoiceValues(['Sí', 'No', 'No estoy seguro(a)']);

  form.addParagraphTextItem()
    .setTitle('1.3 Cuéntennos brevemente la historia del negocio (desde cuándo están en la Calle 40 y cómo ha sido su trayectoria):');

  form.addMultipleChoiceItem()
    .setTitle('1.4 ¿Tienen Misión, Visión y Valores ya redactados por escrito?')
    .setChoiceValues([
      'Sí, los tenemos redactados (los podemos enviar por WhatsApp)',
      'No los tenemos escritos todavía, pero nos gustaría que ustedes nos ayuden a redactarlos',
      'Solo tenemos algunas ideas generales'
    ]);

  form.addParagraphTextItem()
    .setTitle('1.5 Si no los tienen redactados (o si quieren resumirlos aquí), ¿cuál dirían que es la misión y los valores principales con los que atienden a sus clientes?');

  form.addMultipleChoiceItem()
    .setTitle('1.6 En tarjetas, uniformes e Instagram aparecen dos variantes de correo. ¿Cuál es el correo oficial vigente?')
    .setChoiceValues([
      'auto2013c@gmail.com',
      'auto2013c.a@gmail.com',
      'Usamos ambos por igual'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('1.7 ¿Cuál es el usuario oficial de Instagram que usan actualmente?')
    .setChoiceValues([
      '@auto2013ca',
      '@auto2013c.a',
      'Otro'
    ]);

  form.addTextItem()
    .setTitle('1.8 Sobre los flyers y reels que publican (por ejemplo, los de Cashea y servicios): ¿quién los diseña, cada cuánto publican y qué porcentaje aproximado de clientes llega por Instagram?');

  form.addMultipleChoiceItem()
    .setTitle('1.9 ¿Conservan el archivo original del logotipo (editable o PNG sin fondo) para usarlo en los reportes y pantalla del sistema?')
    .setChoiceValues([
      'Sí, lo tenemos disponible',
      'No, solo tenemos imágenes JPG/capturas',
      'No estoy seguro(a)'
    ]);

  form.addCheckboxItem()
    .setTitle('1.10 ¿Qué papelería física usan actualmente en el negocio?')
    .setChoiceValues([
      'Talonarios de nota de entrega',
      'Factura fiscal impresa',
      'Recibos simples',
      'Fichas impresas de vehículos',
      'Tarjetas de presentación con QR',
      'Ninguno impreso (todo digital o en cuaderno)'
    ]);

  form.addParagraphTextItem()
    .setTitle('1.11 Nos comentaron que quieren hacer alianzas o contratos con empresas en el futuro. ¿Qué metas tienen para el taller en 1 a 2 años y qué tipo de empresas les gustaría atender?');

  // =========================================================================
  // SECCIÓN 2 — EQUIPO DE TRABAJO, FUNCIONES Y TALLERES ALIADOS
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('2. Equipo de Trabajo, Funciones y Servicios Externos')
    .setHelpText('Ya tenemos confirmado que son 5 personas: 1 Jefe de mecánica, 1 Mecánico general, 1 Ayudante, y en Administración y Ventas están Salman y María.');

  form.addTextItem()
    .setTitle('2.1 ¿Quién figura como Propietario / Gerente general del negocio y a quién le rinde cuentas el Jefe de mecánica?');

  form.addCheckboxGridItem()
    .setTitle('2.2 Entre Salman y María, marquen quién se encarga normalmente de cada tarea diaria:')
    .setRows([
      'Atender ventas en mostrador',
      'Cobrar y manejar la caja',
      'Comprar repuestos a proveedores',
      'Responder WhatsApp e Instagram',
      'Cargar productos y precios en Treinta',
      'Llenar las fichas de los vehículos',
      'Hacer el cierre diario de cuentas',
      'Calcular y pagar a los mecánicos'
    ])
    .setColumns(['Salman', 'María']);

  form.addCheckboxGridItem()
    .setTitle('2.3 En el galpón (taller), marquen quién realiza cada tipo de trabajo:')
    .setRows([
      'Reparación de motor',
      'Reparación de caja',
      'Tren delantero',
      'Suspensión',
      'Frenos en general',
      'Sistema eléctrico',
      'Limpieza de inyectores',
      'Escaneo / diagnóstico',
      'Cambio de aceite y filtros'
    ])
    .setColumns(['Jefe de mecánica', 'Mecánico general', 'Ayudante']);

  form.addCheckboxItem()
    .setTitle('2.4 ¿Qué trabajos especializados envían a otros talleres o aliados externos cuando hacen falta?')
    .setChoiceValues([
      'Rectificadora de motores / cámaras',
      'Tornería',
      'Alineación y balanceo',
      'Aire acondicionado automotriz',
      'Latonería y pintura',
      'Servicio de grúa externa',
      'Ninguno (todo lo resolvemos dentro)'
    ])
    .showOtherOption(true);

  form.addParagraphTextItem()
    .setTitle('2.5 Cuando envían un trabajo a un tercero (ej. rectificadora o grúa), ¿ustedes lo pagan y se lo suman con recargo a la cuenta del cliente, o lo paga el cliente directo?');

  form.addCheckboxItem()
    .setTitle('2.6 ¿Qué días de la semana hay más movimiento en el taller y en la tienda?')
    .setChoiceValues(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']);

  form.addMultipleChoiceItem()
    .setTitle('2.7 ¿En qué horario suelen tener más trabajo acumulado?')
    .setChoiceValues([
      'Mañana (8:00 a. m. a 11:00 a. m.)',
      'Mediodía (11:00 a. m. a 2:00 p. m.)',
      'Tarde (2:00 p. m. a 5:00 p. m.)',
      'Parejo todo el día'
    ]);

  form.addTextItem()
    .setTitle('2.8 ¿Cómo se comunican durante el día entre el mostrador (Salman/María) y el galpón de mecánica (caminando hasta allá, por llamada, grupo de WhatsApp, papeles)?');

  form.addParagraphTextItem()
    .setTitle('2.9 Si más adelante firman contratos con flotas o empresas, ¿qué necesitarían controlar para ellas (ej. crédito a 15/30 días, órdenes firmadas, reportes por vehículo, facturación mensual)?');

  // =========================================================================
  // SECCIÓN 3 — ATENCIÓN AL CLIENTE, CITAS Y COTIZACIONES
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('3. Atención al Cliente, Citas y Cotizaciones')
    .setHelpText('Ya confirmamos que son multimarcas, venden al público y al taller (sin accesorios ni pintura) y atienden clientes particulares.');

  form.addCheckboxItem()
    .setTitle('3.1 ¿Por cuáles medios llegan más clientes actualmente? (Marquen los principales)')
    .setChoiceValues([
      'Llegan directo al mostrador o al portón del taller',
      'Escriben por WhatsApp (0414-5614508)',
      'Llegan por Instagram o flyers promocionados',
      'Por recomendación de otros clientes',
      'Escanean el QR o ven el catálogo virtual de Treinta'
    ]);

  form.addParagraphTextItem()
    .setTitle('3.2 Cuando un cliente escribe por WhatsApp o Instagram pidiendo precio de un repuesto o de una reparación, ¿cómo es el paso a paso para darle respuesta (quién responde, cómo ven el precio en Treinta y cómo estiman mano de obra sin haber revisado el carro)?');

  form.addMultipleChoiceItem()
    .setTitle('3.3 ¿Cómo manejan el ingreso de vehículos al taller?')
    .setChoiceValues([
      'Estricto orden de llegada',
      'Con cita previa por WhatsApp',
      'Mixto (atienden por llegada y también apartan citas)'
    ]);

  form.addParagraphTextItem()
    .setTitle('3.4 Cuando los puestos del galpón (6 a 8 carros) están llenos y llega otro cliente, ¿qué hacen (lo anotan para el día siguiente, dejan el carro estacionado afuera o esperan que salga uno)?');

  form.addMultipleChoiceItem()
    .setTitle('3.5 ¿Qué genera más movimiento diario en el negocio: vender repuestos en mostrador o hacer reparaciones en el taller?')
    .setChoiceValues([
      'Se venden más repuestos directos en mostrador',
      'Se hacen más servicios mecánicos en el taller',
      'Está bastante parejo (mitad y mitad)'
    ]);

  form.addParagraphTextItem()
    .setTitle('3.6 ¿Cuáles son los 5 servicios mecánicos y los 5 repuestos que más les piden los clientes?');

  form.addMultipleChoiceItem()
    .setTitle('3.7 En promedio, ¿cuántas ventas de repuestos hacen al día en mostrador?')
    .setChoiceValues(['De 1 a 10 al día', 'De 11 a 25 al día', 'De 26 a 50 al día', 'Más de 50 al día']);

  form.addMultipleChoiceItem()
    .setTitle('3.8 En promedio, ¿cuántos vehículos atienden en el taller por semana?')
    .setChoiceValues(['De 1 a 10 a la semana', 'De 11 a 20 a la semana', 'De 21 a 35 a la semana', 'Más de 35 a la semana']);

  form.addCheckboxItem()
    .setTitle('3.9 Sabemos que atienden carros, camionetas, pickups y furgones livianos. Marquen qué tipos de vehículos NO atienden:')
    .setChoiceValues([
      'Motos',
      'Transporte pesado (camiones grandes / gandolas)',
      'Motores diésel',
      'Vehículos híbridos o eléctricos',
      'Atendemos de todo si cabe en el galpón'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('3.10 ¿Por cuánto tiempo mantienen válido un presupuesto o cotización antes de que cambie por la tasa del BCV o disponibilidad?')
    .setChoiceValues(['Solo el mismo día', '24 horas', '48 a 72 horas', '7 días'])
    .showOtherOption(true);

  // =========================================================================
  // SECCIÓN 4 — VENTA DE REPUESTOS EN MOSTRADOR
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('4. Venta Directa de Repuestos en Mostrador')
    .setHelpText('Ya confirmamos que usan Treinta (~1.653 productos) con tasa BCV y aceptan Efectivo USD/Bs, Punto de venta, Transferencia, Pago Móvil, Zelle, Binance y Cashea.');

  form.addParagraphTextItem()
    .setTitle('4.1 Cuéntennos el paso a paso cuando entra un cliente a comprar un repuesto al mostrador (desde que pregunta hasta que se va con su pieza):');

  form.addCheckboxItem()
    .setTitle('4.2 Cuando buscan un repuesto en Treinta durante una venta, ¿cómo lo encuentran más rápido?')
    .setChoiceValues([
      'Buscando por el nombre o modelo del carro',
      'Por código interno (ej. A-200000)',
      'Escaneando el código de barras con pistola lectora',
      'Mirando primero la etiqueta del anaquel y luego en Treinta'
    ]);

  form.addParagraphTextItem()
    .setTitle('4.3 Si un cliente no sabe el nombre exacto de la pieza y trae el repuesto viejo de muestra, ¿cómo hacen para confirmar que el nuevo le sirva y evitar devoluciones?');

  form.addParagraphTextItem()
    .setTitle('4.4 MUY IMPORTANTE — ¿Cómo registran exactamente en Treinta una venta pagada con Cashea (inicial + cuotas) y una venta con pago mixto (ej. mitad en Pago Móvil y mitad en efectivo USD)?');

  form.addCheckboxItem()
    .setTitle('4.5 ¿Qué comprobante le entregan normalmente al cliente cuando compra un repuesto?')
    .setChoiceValues([
      'Nota de entrega en papel',
      'Ticket impreso',
      'Factura fiscal',
      'Captura o resumen por WhatsApp',
      'Ninguno (a menos que el cliente lo pida)'
    ]);

  form.addParagraphTextItem()
    .setTitle('4.6 ¿Cuál es su política si un cliente regresa a cambiar o devolver un repuesto (por ejemplo, si no le sirvió o si es un sensor/parte eléctrica)? ¿Cómo lo revierten luego en Treinta?');

  form.addMultipleChoiceItem()
    .setTitle('4.7 ¿Hacen apartados de repuestos con abono previo o entregas a domicilio (delivery) en Barquisimeto?')
    .setChoiceValues([
      'Solo apartados',
      'Solo delivery',
      'Hacemos ambos (apartados y delivery)',
      'No hacemos ni apartados ni delivery'
    ]);

  // =========================================================================
  // SECCIÓN 5 — RECEPCIÓN DE VEHÍCULOS, FICHAS, DIAGNÓSTICO Y PRESUPUESTO
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('5. Recepción de Vehículos, Fichas, Diagnóstico y Presupuesto')
    .setHelpText('Ya nos confirmaron que anotan en fichas: nombre y apellido, marca, placa, color, kilometraje, fechas, repuestos cambiados y correcciones de fallas.');

  form.addMultipleChoiceItem()
    .setTitle('5.1 Las fichas donde anotan los datos del cliente y las reparaciones, ¿en qué formato las llevan actualmente?')
    .setChoiceValues([
      'Fichas físicas de cartulina o papel en carpeta/archivador',
      'En un cuaderno o libreta',
      'Digital (Excel, Word o notas en la PC/teléfono)',
      'Hojas sueltas'
    ])
    .showOtherOption(true);

  form.addCheckboxItem()
    .setTitle('5.2 Además de nombre, marca, placa, color y kilometraje, ¿qué otros datos anotan (o les gustaría anotar en el nuevo sistema) al recibir un carro?')
    .setChoiceValues([
      'Cédula o RIF del dueño',
      'Teléfono / WhatsApp',
      'Modelo exacto y año del vehículo',
      'Serial de carrocería (VIN)',
      'Nivel de gasolina al entrar',
      'Golpes, rayones o detalles previos',
      'Pertenencias dentro del carro / caucho de repuesto / gato',
      'Firma del cliente autorizando el ingreso'
    ]);

  form.addParagraphTextItem()
    .setTitle('5.3 Describan paso a paso qué ocurre desde que llega un vehículo al portón (rodando o en grúa): ¿quién lo recibe, cuándo llenan la ficha y dónde guardan las llaves?');

  form.addMultipleChoiceItem()
    .setTitle('5.4 En sus publicaciones promocionan "Diagnóstico gratis". ¿Cómo funciona esa regla en la práctica?')
    .setChoiceValues([
      'Siempre es gratis para cualquier vehículo, aunque no repare allí',
      'Es gratis solo si el cliente hace la reparación con nosotros (si no repara, se cobra la revisión)',
      'La revisión visual es gratis, pero el escaneo computarizado sí se cobra',
      'Depende de la promoción del mes'
    ])
    .showOtherOption(true);

  form.addTextItem()
    .setTitle('5.5 Si un cliente decide NO reparar después de revisarlo/escanearlo y corresponde cobrarle el diagnóstico, ¿cuánto cobran normalmente (en USD)?');

  form.addParagraphTextItem()
    .setTitle('5.6 Cuando el mecánico termina de diagnosticar la falla, ¿cómo pasa la información a Salman o María para armar el presupuesto y enviarlo al cliente (desglosan repuestos aparte de mano de obra)?');

  form.addMultipleChoiceItem()
    .setTitle('5.7 En Treinta vimos pagos anotados como "(50%) Pago parcial" y "(80%) Pago parcial". ¿Piden anticipo obligatorio antes de empezar la reparación?')
    .setChoiceValues([
      'Sí, siempre pedimos 50% de anticipo',
      'Pedimos el costo de los repuestos o 80% antes de empezar',
      'Solo pedimos anticipo en trabajos grandes (motor/caja)',
      'No siempre; muchos clientes pagan todo al retirar el carro'
    ])
    .showOtherOption(true);

  form.addParagraphTextItem()
    .setTitle('5.8 ¿Qué pasa si el mecánico ya desarmó parte del carro para revisar y el cliente decide NO hacer el trabajo? Y ¿qué hacen si durante la reparación descubren otra falla escondida?');

  // =========================================================================
  // SECCIÓN 6 — REPARACIÓN EN TALLER Y SUMINISTRO DE REPUESTOS
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('6. Reparación en Taller y Salida de Repuestos del Almacén')
    .setHelpText('Aquí queremos entender bien cómo se conectan los mecánicos del galpón con el almacén de repuestos.');

  form.addParagraphTextItem()
    .setTitle('6.1 ¿Quién decide qué mecánico y qué puesto del galpón toma cada carro, y cómo llevan el control cuando un vehículo se queda varios días (esperando repuesto o rectificadora)?');

  form.addParagraphTextItem()
    .setTitle('6.2 MUY IMPORTANTE (Almacén -> Taller): Cuando el mecánico necesita un repuesto de la tienda para un carro en reparación, ¿cómo lo pide? ¿En qué momento exacto lo descuentan de Treinta (apenas se lo entregan o al cobrar el carro al final)? ¿Qué pasa si devuelve una pieza que no usó?');

  form.addMultipleChoiceItem()
    .setTitle('6.3 ¿Con qué frecuencia llega a pasar que un repuesto entregado al taller se olvida anotar o descontar antes de cerrar la cuenta del cliente?')
    .setChoiceValues([
      'Nunca nos ha pasado',
      'Rara vez (1 o 2 veces cada varios meses)',
      'Algunas veces al mes',
      'Con bastante frecuencia'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('6.4 Si para una reparación falta un repuesto que ustedes NO tienen en existencia en tienda, ¿qué hacen normalmente?')
    .setChoiceValues([
      'El taller lo compra en otro lado y lo suma a la cuenta del cliente (con margen)',
      'El taller lo compra y lo cobra al mismo costo que salió',
      'Se le pide al cliente que vaya a comprarlo y lo traiga',
      'Depende del repuesto o del cliente'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('6.5 Cuando el cliente trae sus propios repuestos, ¿los instalan y cambia algo en la mano de obra o en la garantía?')
    .setChoiceValues([
      'Sí los instalamos al mismo precio y con garantía normal de mano de obra',
      'Sí los instalamos, pero sin garantía sobre la pieza (o con ajuste en mano de obra)',
      'No instalamos repuestos traídos por el cliente'
    ])
    .showOtherOption(true);

  form.addParagraphTextItem()
    .setTitle('6.6 Antes de avisar al cliente que el vehículo está listo, ¿quién hace la prueba final (encendido, rodaje, fugas) y si acostumbran entregarle las piezas viejas y mandarle fotos/videos por WhatsApp?');

  // =========================================================================
  // SECCIÓN 7 — ENTREGA DEL VEHÍCULO, COBROS, DEUDAS Y GARANTÍAS
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('7. Entrega del Vehículo, Cobros, Deudas y Garantías');

  form.addParagraphTextItem()
    .setTitle('7.1 Al terminar la reparación, ¿cómo suman el total final (repuestos del almacén + mano de obra + trabajos externos), quién cobra al cliente y quién entrega las llaves?');

  form.addMultipleChoiceItem()
    .setTitle('7.2 La pestaña "Deudas" que usan en Treinta, ¿la utilizan solo para controlar abonos mientras el carro sigue en el taller, o también entregan vehículos con saldo pendiente (crédito/fiado)?')
    .setChoiceValues([
      'El carro NO sale del taller hasta estar 100% pagado (o aprobado con Cashea)',
      'Solo entregamos con saldo pendiente a clientes muy conocidos o de confianza',
      'Sí damos crédito con plazo definido'
    ]);

  form.addTextItem()
    .setTitle('7.3 Si un cliente hace un abono un día (ej. 50% el lunes) y paga el resto otro día (ej. viernes) y la tasa BCV subió, ¿mantienen la deuda en dólares y recalculan en Bs a la tasa del día en que paga?');

  form.addCheckboxItem()
    .setTitle('7.4 ¿Qué documento o soporte recibe el cliente al retirar su vehículo reparado?')
    .setChoiceValues([
      'Nota de entrega con detalle de repuestos y mano de obra',
      'Factura fiscal',
      'Copia o foto de la ficha del vehículo',
      'Mensaje o resumen por WhatsApp',
      'Solo comprobante del pago'
    ]);

  form.addParagraphTextItem()
    .setTitle('7.5 ¿Qué garantía ofrecen por la mano de obra (ej. cuántos días o kilómetros) y qué garantía tienen los repuestos instalados (mecánicos vs. eléctricos/sensores)?');

  form.addParagraphTextItem()
    .setTitle('7.6 Si un cliente regresa reclamando por la misma falla días después de entregarle el carro, ¿cómo buscan su historial en las fichas y cómo manejan la revisión en garantía?');

  form.addTextItem()
    .setTitle('7.7 ¿Qué hacen si terminan un carro y el cliente tarda varios días o semanas en ir a pagarlo y retirarlo?');

  // =========================================================================
  // SECCIÓN 8 — INVENTARIO Y COMPRAS A PROVEEDORES
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('8. Control de Inventario y Compras a Proveedores')
    .setHelpText('Vimos que ya tienen ~1.653 productos en Treinta con código interno (ej. A-200000), alerta de unidades bajas y anaqueles etiquetados.');

  form.addMultipleChoiceItem()
    .setTitle('8.1 ¿Cada cuánto revisan las alertas de "Unidades bajas" en Treinta y cada cuánto hacen conteo físico de los anaqueles?')
    .setChoiceValues([
      'Alertas diario / Conteo mensual',
      'Alertas semanal / Conteo trimestral o semestral',
      'Revisamos solo cuando se acaba un producto en mostrador',
      'Otro ritmo'
    ])
    .showOtherOption(true);

  form.addParagraphTextItem()
    .setTitle('8.2 ¿Cómo hacen los pedidos a sus proveedores (ej. Valvoline, Hybrid, Zoto, Master King, MHW)? ¿Compran de contado, a crédito (cuántos días) o en consignación?');

  form.addParagraphTextItem()
    .setTitle('8.3 Cuando llega mercancía nueva con factura de compra, expliquen paso a paso cómo la ingresan: ¿quién revisa la factura, cómo cargan el producto en Treinta, cómo sacan el precio de venta desde el costo en USD y cómo asignan el código interno (A-XXXXXX)?');

  form.addMultipleChoiceItem()
    .setTitle('8.4 ¿Cómo manejan los consumibles de uso general en el taller (silicón, grasa, teipe, tirrap, solventes, estopa, limpiador de frenos)?')
    .setChoiceValues([
      'Se descuentan del inventario y se cobran en la cuenta del cliente',
      'Los asume el taller como gasto operativo del negocio',
      'Se cobra un monto fijo o estimado de consumibles por reparación'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('8.5 ¿Traen repuestos especiales por encargo (que no tienen en stock) pidiendo anticipo al cliente?')
    .setChoiceValues([
      'Sí, pedimos anticipo (indicar % en la siguiente pregunta o si aplica)',
      'No trabajamos por encargo',
      'Solo en casos puntuales de clientes conocidos'
    ]);

  form.addTextItem()
    .setTitle('8.6 Si detectan un repuesto dañado, vencido o un faltante en el almacén, ¿quién autoriza ajustar la cantidad en el sistema y cómo lo registran?');

  // =========================================================================
  // SECCIÓN 9 — CAJA DIARIA, GASTOS Y PAGOS / COMISIONES DEL PERSONAL
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('9. Caja Diaria, Gastos y Pagos del Personal');

  form.addParagraphTextItem()
    .setTitle('9.1 ¿Cómo hacen el cierre de caja al final del día (quién lo hace, a qué hora, cómo cuadran efectivo USD/Bs, punto, Pago Móvil, Zelle, Binance y Cashea, y cómo actualizan la tasa BCV)?');

  form.addCheckboxItem()
    .setTitle('9.2 ¿Dónde anotan actualmente los gastos diarios del taller y la tienda (servicios, comida, herramientas, consumibles, envíos)?')
    .setChoiceValues([
      'En el módulo de Gastos de Treinta',
      'En un cuaderno o libreta',
      'En una hoja de Excel',
      'No se anotan todos los gastos menudos'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('9.3 MUY IMPORTANTE — ¿Cómo se calcula el pago del Jefe de mecánica, del Mecánico general y del Ayudante?')
    .setChoiceValues([
      'Sueldo fijo (semanal o quincenal)',
      'Porcentaje (%) por cada mano de obra realizada',
      'Esquema mixto (sueldo base fijo + porcentaje por trabajo)',
      'Otro esquema'
    ])
    .showOtherOption(true);

  form.addParagraphTextItem()
    .setTitle('9.4 Detallen cómo funciona ese pago: ¿qué porcentaje o regla aplica a cada uno (Jefe de mecánica, Mecánico general, Ayudante), cada cuánto cobran (semanal/quincenal) y cómo anotan hoy qué trabajos hizo cada quien (y si piden vales/adelantos)?');

  form.addCheckboxItem()
    .setTitle('9.5 Pensando en reportes y consultas rápidas del nuevo sistema SIGA13 (incluso preguntando con lenguaje natural a la IA), ¿qué información les gustaría ver en segundos?')
    .setChoiceValues([
      'Ganancia neta real por cada vehículo / orden (separando repuestos, mano de obra y gastos)',
      'Cuánto cobrar o pagarle a cada mecánico en la semana/quincena',
      'Cierre de caja diario separado por método de pago (USD, Bs, Cashea, Zelle, etc.)',
      'Historial completo de un vehículo con solo escribir la placa',
      'Repuestos más vendidos, más rentables y alertas de stock crítico',
      'Lista de clientes con pagos pendientes o abonos'
    ])
    .showOtherOption(true);

  // =========================================================================
  // SECCIÓN 10 — EQUIPOS DEL TALLER, COMPUTADORA E INTERNET
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('10. Equipos del Taller, Computadora e Internet')
    .setHelpText('En las fotos vimos una PC de escritorio con monitor Samsung en el mostrador, otro equipo pequeño junto al monitor, cámaras CCTV y aire split.');

  form.addCheckboxItem()
    .setTitle('10.1 De estos equipos de taller, marquen cuáles tienen propios actualmente:')
    .setChoiceValues([
      'Escáner automotriz propio',
      'Compresor de aire',
      'Máquina o banco de limpieza de inyectores',
      'Cargador / probador de baterías',
      'Prensa hidráulica y polipasto / señorita (ya vistos)'
    ])
    .showOtherOption(true);

  form.addTextItem()
    .setTitle('10.2 Sobre la computadora del mostrador: ¿qué Windows tiene (Windows 10, 11, 7), cuánta memoria RAM tiene y cómo funciona de velocidad? Y ¿qué equipo es exactamente el que está al lado del monitor Samsung (impresora térmica, punto de venta, router, DVR)?');

  form.addMultipleChoiceItem()
    .setTitle('10.3 ¿Tienen impresora funcional para imprimir órdenes/notas de entrega y lector de código de barras USB?')
    .setChoiceValues([
      'Tenemos ambos (impresora y lector de código de barras)',
      'Solo tenemos impresora',
      'Solo tenemos lector de código de barras',
      'No tenemos ninguno de los dos por ahora'
    ]);

  form.addTextItem()
    .setTitle('10.4 ¿Qué proveedor de internet usan en el local, qué tan estable es la conexión y si tienen respaldo eléctrico (UPS/regulador/planta) cuando falla la luz?');

  form.addCheckboxItem()
    .setTitle('10.5 ¿En qué dispositivos les gustaría usar el nuevo sistema SIGA13 (versión Web y App Móvil)?')
    .setChoiceValues([
      'Computadora del mostrador (Sistema Web)',
      'Teléfonos de Salman y María',
      'Teléfono del Jefe de mecánica (para anotar diagnósticos/avances en el galpón)',
      'Tablet o laptop adicional'
    ]);

  form.addMultipleChoiceItem()
    .setTitle('10.6 ¿Necesitan poder consultar o usar el sistema desde fuera del taller (desde casa o comprando repuestos) o solo dentro del local?')
    .setChoiceValues([
      'Sí, poder entrar por internet desde cualquier lugar',
      'Solo dentro del taller/tienda (red local)',
      'Principalmente en el local, pero con consulta remota para gerencia'
    ]);

  // =========================================================================
  // SECCIÓN 11 — EXPERIENCIA CON TREINTA, PRIORIDADES Y PERMISOS
  // =========================================================================
  form.addPageBreakItem()
    .setTitle('11. Experiencia con Treinta, Prioridades y Permisos')
    .setHelpText('Última sección: con esto definimos cómo migrar sus 1.653 productos y qué podrá hacer cada persona dentro de SIGA13.');

  form.addMultipleChoiceItem()
    .setTitle('11.1 ¿Pagan suscripción mensual/anual en Treinta o usan la versión gratuita?')
    .setChoiceValues(['Versión gratuita', 'Plan de pago', 'No estoy seguro(a)']);

  form.addMultipleChoiceItem()
    .setTitle('11.2 ¿Saben si Treinta les permite exportar sus 1.653 productos a Excel o CSV para pasarlos directo al nuevo sistema sin cargar uno por uno?')
    .setChoiceValues(['Sí permite exportar', 'No permite / solo en plan pago', 'No lo hemos intentado (podemos revisarlo juntos)']);

  form.addTextItem()
    .setTitle('11.3 ¿Utilizaron algún otro sistema administrativo antes de Treinta? Si es así, ¿qué les gustó y por qué dejaron de usarlo?');

  form.addGridItem()
    .setTitle('11.4 En escala del 1 al 5, ¿qué tanto les afecta actualmente cada situación en el día a día? (1 = Nunca ocurre / No afecta | 5 = Muy grave / Pasa casi todos los días)')
    .setRows([
      'Mezclar ventas de mostrador con abonos parciales de taller en Treinta',
      'Demora o dificultad buscando fichas viejas para ver el historial de un carro',
      'Piezas entregadas al taller que se olvidan descontar o cobrar a tiempo',
      'Tiempo que toma armar presupuestos detallados (repuestos + mano de obra + tasa BCV)',
      'Trabajo doble al registrar pagos mixtos, cuotas de Cashea o saldos en Deudas',
      'Tiempo calculando manualmente pagos o comisiones de los mecánicos',
      'Falta de reportes claros de ganancia neta real (restando costos y gastos)',
      'Tiempo verificando precios actualizados a tasa BCV y existencia real en anaquel'
    ])
    .setColumns(['1 (No afecta)', '2 (Rara vez)', '3 (A veces)', '4 (Frecuente)', '5 (Muy grave)']);

  form.addParagraphTextItem()
    .setTitle('11.5 De todo su trabajo diario, ¿cuál es el problema #1 que más tiempo o dinero les hace perder hoy y quieren resolver primero?');

  form.addCheckboxItem()
    .setTitle('11.6 Escojan las 3 funciones más urgentes que quieren listas primero en el sistema SIGA13:')
    .setChoiceValues([
      'Órdenes de trabajo e historial por placa (reemplazar fichas de papel)',
      'Control de inventario y cruce automático Almacén -> Taller',
      'Caja bimoneda (USD/Bs), pagos mixtos, Cashea y cuentas por cobrar',
      'Cálculo automático de comisiones/pagos de mecánicos',
      'Presupuestos y notas de entrega listas para enviar por WhatsApp / imprimir',
      'Reportes automáticos y consultas inteligentes (IA)'
    ]);

  form.addCheckboxGridItem()
    .setTitle('11.7 Marquen qué acciones debería tener permitidas cada integrante del equipo dentro del nuevo sistema:')
    .setRows([
      'Ver precios de costo y margen de ganancia',
      'Registrar ventas de mostrador y cobros en caja',
      'Recibir vehículos y abrir órdenes/fichas',
      'Anotar diagnósticos y fallas desde el celular en patio',
      'Solicitar o despachar repuestos para un carro',
      'Modificar precios, tasa BCV o ajustar inventario',
      'Ver reportes de ingresos, ganancias y cierres',
      'Administrar usuarios y liquidar pagos de mecánicos'
    ])
    .setColumns(['Salman', 'María', 'Jefe de mecánica', 'Mecánico general', 'Ayudante']);

  form.addParagraphTextItem()
    .setTitle('11.8 ¿Hay algún otro detalle, regla especial del taller o idea que quieran agregar para que el sistema quede exactamente como lo necesitan?');

  // =========================================================================
  // VINCULAR HOJA DE RESPUESTAS, MOVER A CARPETA DE DRIVE E IMPRIMIR ENLACES
  // =========================================================================
  var ss = SpreadsheetApp.create('Respuestas — Levantamiento Operativo Auto 2013 C.A. (SIGA13)');
  form.setDestination(FormApp.DestinationType.SPREADSHEET, ss.getId());

  try {
    var folder = DriveApp.getFolderById(TARGET_FOLDER_ID);
    DriveApp.getFileById(form.getId()).moveTo(folder);
    DriveApp.getFileById(ss.getId()).moveTo(folder);
  } catch (e) {
    Logger.log('MOVE_WARN: ' + e);
  }

  var publishedUrl = form.getPublishedUrl();
  var shortUrl = '';
  try {
    shortUrl = form.shortenFormUrl(publishedUrl);
  } catch (e) {
    shortUrl = publishedUrl;
  }

  Logger.log('FORM_ID: ' + form.getId());
  Logger.log('EDIT_URL: ' + form.getEditUrl());
  Logger.log('SHARE_URL: ' + publishedUrl);
  Logger.log('SHORT_URL: ' + shortUrl);
  Logger.log('SHEET_URL: ' + ss.getUrl());
}
