# Taller - Sistema para almacenamiento de peliculas y su clasificacion 
Este proyecto es un taller de Programacion Orientada a Objetos en PHP con el fin de practicar nuestros conocimientos.
Este codigo tiene como fin registrar manualmente las peliculas dentro del sistema, tambien una claificacion y otras funciones pequeñas 

## Estrcutura del Proyecto 
Este proyecto utiliza el modelo Vista-Controlador explicado de la siguiente manera:


**Controller**:Esta parte contiene el controlador del proyecto , su funcion es crear peliculas manualmente ejecutar funciones de agregacion de calificacion y finalmente mandar las peliculas a un array para por medio de un FOR EACH imprimirla.


**Model**:Aca es donde esta guardada el Objeto pelicula, con sus atributos, su gets y las siguientes funciones:
- Agregar Calificacion: Esta funcion permite primero validar si la calificacion agregada entra en el rango de 1 a 5, y si el numero pertenece a ese rango se agrega al array de calificaciones.
- Calcular Promedio: Funcion encargada de tomar el array de calificaciones y generar un promedio de la calificacion de la pelicula por medio de un COUNT y un ARRAY SUM.
- Horas a Minutos: Esta funcion solo sirve para convertir los minutos de una pelicula a horas.
- Obtener Info: Funcion encargada de solamente imprimir un texto organizado de los diferentes datos de la peliculan y las funciones de Promedio de la calificacion y convetir minutos a horas.


**Vista**: Es la parte "Grafica" del codigo, donde por medio de una funcion se imprime los diferentes datos de las pelicula.


**Index**: Corazon del sistema, donde se llama el Controller del proyecto ya que este cuenta la parte del codigo que ejecuta la vista y un Autoload Manual 


## Como ejecutar 
1. Hacer un git clone a su carpeta de confiaza 
2. ejecutar dentro de la carpeta de HTDOCS de apache o con el comando PHP-S
3. Nada mas