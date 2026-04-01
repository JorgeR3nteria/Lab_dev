"""datos = []
numeros_positivos = []

cantidad = int(input("Cuantos datos deseas ingresar?: "))

# Registro de datos
for i in range(cantidad):
    try:
        registrar = int(input(f"Digite el {i+1} dato: "))
        datos.append(registrar)
    except ValueError:
        print("Error en los datos numericos")    
        
# Filtro de datos
for numeros in datos:
    if numeros > 0:
        numeros_positivos.append(numeros)
        
if not numeros_positivos:
    print("No se encontraron datos")
else:
    #Procesar
    total = sum(numeros_positivos)
    promedio = total / len(numeros_positivos)
    mayor = max(numeros_positivos)

    # Resultado
    print("Datos procesados")
    print("La suma total de los datos ingresados es: ", total)
    print("El promedio es: ", promedio)
    print("El numero mayor es: ", mayor)
---------- // ---------- // ---------- // ---------- // ---------- """

datos = []

cantidad = int(input("¿Cuantos numeros deseas ingresar?: "))

for numeros in range(cantidad):
    try:
        registro = int(input(f"Ingrese el {numeros+1} numero: "))
        if registro > 0:
            datos.append(registro)    
    except ValueError:
        print("Error, ingresaste un numero invalido")
if not datos:
    print("No se encontraron datos.")
else:
    # Procesamiento
    total = sum(datos)
    promedio = total / len(datos)
    numero_mayor = max(datos)
    # Resultado
    print("Datos filtrados")
    print("Los datos registrados fueron: ", datos)
    print("El numero mayor: ", numero_mayor)
    print("El promedio es de: ", promedio)
    print("El total es: ", total)
