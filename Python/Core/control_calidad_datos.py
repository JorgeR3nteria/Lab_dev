registrados = []
datos_invalidos = 0

print("Introduce solo numeros de 1 a 100")
cantidad = int(input("¿Cuantos numeros deseas registrar?: "))
    
for i in range(cantidad):
    try:
        numero = int(input(f"Digita el {i+1} numero: "))
        
        if 1 <= numero <= 100:
            print("Registrado exitosamente")
            registrados.append(numero)
            
        else:
            print("Dato invalido, intenta nuevamente")
            datos_invalidos+=1
    except ValueError:
        print("Error: Por favor, ingrese un valor numérico entero.")
        datos_invalidos+=1

if not registrados:
    print("No se encontraron datos validos")
else:
    #Procesamiento
    total = sum(registrados)
    promedio = total / len(registrados)
    numero_mayor = max(registrados)
    #Resultados
    print("Datos procesados")
    print(f"El numero mayor: {numero_mayor}")
    print(f"El promedio total es: {promedio}")
    print(f"El total es de: {total}")
    print("Datos invalidos: ", datos_invalidos) 