<?php

$lang['settings.settings'] = 'Ajustes';

$lang['settings.email'] = 'Correo electrónico';
$lang['settings.email.enabled'] = 'Activar';
$lang['settings.email.host'] = 'Servidor SMTP';
$lang['settings.email.port'] = 'Puerto SMTP';
$lang['settings.email.encryption'] = 'Cifrado';
$lang['settings.email.encryption.none'] = 'Ninguno';
$lang['settings.email.username'] = 'Usuario SMTP';
$lang['settings.email.password'] = 'Contraseña SMTP';
$lang['settings.email.from_email'] = 'Dirección de envío';
$lang['settings.email.from_name'] = 'Nombre de envío';
$lang['settings.email.save.success'] = 'La configuración de correo se ha actualizado.';
$lang['settings.email.test.title'] = 'Enviar un correo de prueba';
$lang['settings.email.test.hint'] = 'Guarda primero tu configuración y luego envía un correo de prueba para confirmar que funciona.';
$lang['settings.email.test.send_to'] = 'Enviar a';
$lang['settings.email.test.button'] = 'Enviar correo de prueba';
$lang['settings.email.test.body'] = 'Este es un correo de prueba de classroombookings. Si lo has recibido, tu configuración de correo funciona.';
$lang['settings.email.test.success'] = 'Correo de prueba enviado correctamente.';
$lang['settings.email.test.error'] = 'No se pudo enviar el correo de prueba. Revisa tu configuración y el registro de la aplicación.';

$lang['settings.board'] = 'Panel de disponibilidad';
$lang['settings.board.intro'] = 'Elige qué salas aparecen en el panel público "ahora / a continuación" (accesible sin iniciar sesión). Solo se muestran las salas ocupadas.';
$lang['settings.board.save.success'] = 'La configuración del panel se ha actualizado.';
$lang['settings.board.no_rooms'] = 'Todavía no se ha configurado ninguna sala.';

$lang['settings.stats'] = 'Estadísticas de ocupación';
$lang['settings.stats.intro'] = 'Compara el uso de las salas por sala, mes y año. Elige los años, las salas y la medida a comparar.';
$lang['settings.stats.help'] = 'Ocupación = franjas reservadas ÷ franjas disponibles (periodos reservables en días no festivos dentro de una sesión). Las reservas canceladas no se cuentan. Pasa el ratón sobre una celda para ver reservadas / disponibles.';
$lang['settings.stats.apply'] = 'Aplicar';
$lang['settings.stats.select_all'] = 'Seleccionar todo';
$lang['settings.stats.select_none'] = 'Quitar selección';
$lang['settings.stats.no_data'] = 'Sin datos para esta selección.';
$lang['settings.stats.filter.years'] = 'Años';
$lang['settings.stats.filter.metric'] = 'Medida';
$lang['settings.stats.filter.rooms'] = 'Salas';
$lang['settings.stats.filter.detail_period'] = 'Periodo mostrado en la tabla sala por mes';
$lang['settings.stats.filter.group_by'] = 'Agrupar';
$lang['settings.stats.filter.seasons'] = 'Temporadas';
$lang['settings.stats.group_by.season'] = 'Por temporada';
$lang['settings.stats.group_by.year'] = 'Por año natural';
$lang['settings.stats.metric.rate'] = 'Tasa de ocupación';
$lang['settings.stats.metric.count'] = 'Número de reservas';
$lang['settings.stats.summary.bookings'] = 'Reservas';
$lang['settings.stats.summary.slots'] = 'Franjas disponibles';
$lang['settings.stats.summary.rate'] = 'Tasa de ocupación';
$lang['settings.stats.by_room'] = 'Por sala';
$lang['settings.stats.by_year'] = 'Por año';
$lang['settings.stats.by_season'] = 'Por temporada';
$lang['settings.stats.by_month'] = 'Por mes (todas las salas seleccionadas)';
$lang['settings.stats.by_room_month'] = 'Sala por mes — %s';
$lang['settings.stats.col.room'] = 'Sala';
$lang['settings.stats.col.month'] = 'Mes';
$lang['settings.stats.col.total'] = 'Total';
$lang['settings.stats.col.bookings'] = 'Reservas';
$lang['settings.stats.col.slots'] = 'Franjas';
$lang['settings.stats.col.rate'] = 'Tasa';

$lang['settings.backup'] = 'Copia de seguridad';

$lang['settings.backup.local.title'] = 'Copia de seguridad local';
$lang['settings.backup.local.intro'] = 'Descarga una copia de seguridad completa de tus datos (base de datos y archivos subidos) en un único archivo.';
$lang['settings.backup.local.download'] = 'Descargar copia de seguridad';
$lang['settings.backup.error.create'] = 'No se pudo crear la copia de seguridad. Consulta el registro de la aplicación para más detalles.';

$lang['settings.backup.restore.title'] = 'Restaurar desde una copia de seguridad';
$lang['settings.backup.restore.warning'] = 'Restaurar una copia de seguridad reemplaza TODOS los datos actuales por el contenido del archivo. Esta acción no se puede deshacer. Se toma automáticamente una copia de seguridad del estado actual antes de restaurar.';
$lang['settings.backup.restore.file'] = 'Archivo de copia de seguridad';
$lang['settings.backup.restore.confirm_label'] = 'Escribe "%s" para confirmar';
$lang['settings.backup.restore.button'] = 'Restaurar';
$lang['settings.backup.restore.bad_confirmation'] = 'El texto de confirmación no coincide. No se ha restaurado nada.';
$lang['settings.backup.restore.success'] = 'La copia de seguridad se ha restaurado.';
$lang['settings.backup.restore.error'] = 'Error al restaurar. Consulta el registro de la aplicación para más detalles.';

$lang['settings.backup.drive.title'] = 'Google Drive';
$lang['settings.backup.drive.intro'] = 'Conecta tu propia cuenta de Google para enviar copias de seguridad a Drive y restaurarlas. Deberás crear credenciales OAuth en tu propio proyecto de Google Cloud Console y registrar la URL de redirección que se muestra a continuación.';
$lang['settings.backup.drive.redirect_uri_label'] = 'URL de redirección a registrar en Google';
$lang['settings.backup.drive.client_id'] = 'ID de cliente';
$lang['settings.backup.drive.client_secret'] = 'Secreto de cliente';
$lang['settings.backup.drive.save.success'] = 'Las credenciales de Google Drive se han guardado.';
$lang['settings.backup.drive.status.connected'] = 'Conectado a Google Drive.';
$lang['settings.backup.drive.connect'] = 'Conectar Google Drive';
$lang['settings.backup.drive.connect.success'] = 'Google Drive conectado correctamente.';
$lang['settings.backup.drive.disconnect'] = 'Desconectar';
$lang['settings.backup.drive.disconnect.success'] = 'Google Drive se ha desconectado.';
$lang['settings.backup.drive.backup_now'] = 'Guardar en Drive ahora';
$lang['settings.backup.drive.upload.success'] = 'Copia de seguridad subida a Google Drive correctamente.';
$lang['settings.backup.drive.error.no_credentials'] = 'Guarda primero tu ID de cliente y secreto de Google.';
$lang['settings.backup.drive.error.auth_failed'] = 'La autorización de Google Drive ha fallado.';
$lang['settings.backup.drive.error.not_connected'] = 'Google Drive no está conectado.';
$lang['settings.backup.drive.error.upload'] = 'No se pudo subir la copia de seguridad a Google Drive.';
$lang['settings.backup.drive.error.download'] = 'No se pudo descargar la copia de seguridad desde Google Drive.';
$lang['settings.backup.drive.error.delete'] = 'No se pudo eliminar la copia de seguridad de Google Drive.';
$lang['settings.backup.drive.delete.success'] = 'La copia de seguridad se ha eliminado de Google Drive.';
$lang['settings.backup.drive.files.title'] = 'Copias de seguridad en Drive';
$lang['settings.backup.drive.files.name'] = 'Nombre';
$lang['settings.backup.drive.files.date'] = 'Fecha';
$lang['settings.backup.drive.files.delete'] = 'Eliminar';
$lang['settings.backup.drive.files.delete_confirm'] = '¿Eliminar definitivamente "%s" de Google Drive? Esta acción no se puede deshacer.';
$lang['settings.backup.drive.files.empty'] = 'Todavía no hay copias de seguridad en Google Drive.';
$lang['settings.backup.drive.files.auto_prune'] = 'La copia de seguridad diaria automática (cron) conserva solo las 7 copias más recientes en Google Drive y elimina las más antiguas.';

$lang['settings.general.bookings'] = 'Reservas';
$lang['settings.general.datetime'] = 'Fechas y horas';
$lang['settings.general.datetime.hint'] = 'Las fechas siguen el formato PHP';
$lang['settings.general.datetime.link'] = 'ver referencia';
$lang['settings.general.login_message'] = 'Mensaje de inicio de sesión';
$lang['settings.general.login_message.hint'] = 'Muestra un mensaje personalizado a los usuarios en la página de inicio de sesión.';
$lang['settings.general.maintenance_mode'] = 'Modo de mantenimiento';
$lang['settings.general.maintenance_mode.hint'] = 'Activar el modo de mantenimiento impide que las cuentas de usuario vean y realicen reservas, a menos que estén exentas a través de los permisos de su Rol. Todos los usuarios aún pueden iniciar sesión para hacer cambios en su propia cuenta o cambiar su contraseña.';
$lang['settings.general.experimental_features'] = 'Funciones experimentales';
$lang['settings.general.experimental_features.hint'] = 'Pruebe funciones nuevas y experimentales.';

$lang['settings.general.displaytype.label'] = 'Tipo de visualización';
$lang['settings.general.displaytype.hint'] = 'Especifique el enfoque principal y el modo de visualización de la página de reservas.';
$lang['settings.general.displaytype.day'] = 'Día';
$lang['settings.general.displaytype.day.hint'] = 'se muestran todos los períodos y salas para la fecha seleccionada.';
$lang['settings.general.displaytype.room'] = 'Sala';
$lang['settings.general.displaytype.room.hint'] = 'se muestran todos los períodos y días de la semana para la sala seleccionada.';

$lang['settings.general.columns.label'] = 'Columnas';
$lang['settings.general.columns.hint'] = 'Seleccione qué datos deben mostrarse horizontalmente en la parte superior de la página de reservas. La opción no seleccionada se mostrará verticalmente.';
$lang['settings.general.columns.days'] = 'Días';
$lang['settings.general.columns.periods'] = 'Períodos';
$lang['settings.general.columns.rooms'] = 'Salas';
$lang['settings.general.columns.error'] = 'La columna seleccionada es incompatible con el tipo de visualización.';

$lang['settings.general.grid_highlight.label'] = 'Resaltado de cuadrícula';
$lang['settings.general.grid_highlight.hint'] = 'Aplica un efecto de resaltado de color a las franjas enfocadas con el ratón en la cuadrícula de reservas.';

$lang['settings.general.timezone.label'] = 'Zona horaria';

$lang['settings.general.date_format_long.label'] = 'Formato de fecha largo';
$lang['settings.general.date_format_long.hint'] = 'Formato de fecha largo mostrado en la parte superior de la página de reservas.';

$lang['settings.general.date_format_weekday.label'] = 'Formato de fecha de día de la semana';
$lang['settings.general.date_format_weekday.hint'] = 'Formato de fecha corto para un día de la semana específico.';

$lang['settings.general.time_format_period.label'] = 'Formato de hora del período';
$lang['settings.general.time_format_period.hint'] = 'Formato de hora para los períodos.';

$lang['settings.general.login_message_text'] = 'Mensaje';

$lang['settings.general.maintenance_mode_message'] = 'Mensaje';
$lang['settings.general.maintenance_mode_message.hint'] = 'Este es el mensaje que se mostrará a los usuarios durante el modo de mantenimiento.';

$lang['settings.save.success'] = 'Los ajustes han sido actualizados.';
