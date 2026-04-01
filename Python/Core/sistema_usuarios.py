# Funciones
def validar_edad(edad):
    return edad >= 18

def validar_email(email):
    return "@" in email and "." in email

sistema_usuario = []
usuarios_invalidos = 0

cantidad = int(input("¿Cuantos usuarios deseas registrar?: "))

for i in range(cantidad):
    try:
        nombre = input("Digite su nombre: ")
        edades = int(input("Cual es su edad: "))
        correo = input("Introduzca su correo: ")
            
        registrar_usuario = {"nombre":nombre, "edad":edades, "correo":correo}

        if validar_edad(edades) and validar_email(correo):
            print("Usuario registrado exitosamente")
            sistema_usuario.append(registrar_usuario)
        else:
            print("Error, Hay un dato erroneo")
            usuarios_invalidos +=1

    except ValueError:
        print("Error, introduciste erroneamente un dato")
        usuarios_invalidos +=1
print("Usuarios registrados: ", sistema_usuario)
print("Cantidad de invalidos: ", usuarios_invalidos)