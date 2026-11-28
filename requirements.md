# Especificación · App de Comentarios

## Seguridad

REQ-SEC-01 Cuando el sistema reciba un identificador de publicación en una consulta, el sistema deberá usarlo solo como parámetro de una consulta preparada.
Verifica: Semgrep + test de inyección

REQ-SEC-02 Cuando se muestre el texto de un comentario, el sistema deberá escapar el contenido antes de renderizarlo.
Verifica: test con <script>

REQ-SEC-03 Si un cambio no supera pruebas o análisis, entonces el pipeline deberá impedir su integración.
Verifica: protección de rama en main
