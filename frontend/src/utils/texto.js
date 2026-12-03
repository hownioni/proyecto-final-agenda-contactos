// El API guarda el texto escapado con htmlspecialchars(), así que devuelve
// entidades como &amp; o &#039;. Se decodifican antes de mostrarlas o editarlas.
// Un <textarea> interpreta su contenido como texto, sin ejecutar nada.
const area = typeof document !== 'undefined' ? document.createElement('textarea') : null

export function decodificar(valor) {
  if (valor === null || valor === undefined) return ''
  const texto = String(valor)
  if (!area || !texto.includes('&')) return texto
  area.innerHTML = texto
  return area.value
}

export function normalizarContacto(contacto = {}) {
  return {
    id: contacto.id,
    nombre: decodificar(contacto.nombre),
    apellido: decodificar(contacto.apellido),
    telefono: decodificar(contacto.telefono),
    email: decodificar(contacto.email),
    direccion: decodificar(contacto.direccion),
    notas: decodificar(contacto.notas),
    foto: contacto.foto || '',
  }
}

export function normalizarUsuario(usuario = {}) {
  return {
    id: usuario.id,
    nombre_de_usuario: decodificar(usuario.nombre_de_usuario),
    foto: usuario.foto || '',
  }
}

export function nombreCompleto(contacto) {
  return [contacto.nombre, contacto.apellido].filter(Boolean).join(' ')
}
