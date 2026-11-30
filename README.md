<div align="center">

# Proyecto Unidad 2 — Seguridad Informática
### Auditoría y Hardening: Redes Inalámbricas, MITM, Criptografía y Seguridad Web

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=700&size=26&duration=2800&pause=900&color=00FF9C&center=true&vCenter=true&width=820&height=80&lines=Auditoria+de+Redes+Inalambricas;MITM+%2B+Criptografia+en+transito;Seguridad+Web+%2F+OWASP+Top+10;Explotacion+controlada+%26+Remediacion" alt="typing banner" />

<br>

![Estado](https://img.shields.io/badge/estado-completado-00FF9C?style=for-the-badge)
![Kali](https://img.shields.io/badge/Kali_Linux-557C94?style=for-the-badge&logo=kalilinux&logoColor=white)
![Wireshark](https://img.shields.io/badge/Wireshark-1679A7?style=for-the-badge&logo=wireshark&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)
![Laboratorio](https://img.shields.io/badge/Laboratorio-VM_aislada-0B3D2E?style=for-the-badge)

</div>

---

## Video

<div align="center">

[![Ver la demostración del proyecto en YouTube](https://img.youtube.com/vi/GjeZ0otByUI/hqdefault.jpg)](https://youtu.be/GjeZ0otByUI)

**[▶ Ver el video completo de la auditoría](https://youtu.be/GjeZ0otByUI)**

</div>

---

> ### Aviso ético y de alcance
> **Todo** el trabajo ofensivo de este repositorio se ejecutó **exclusivamente sobre activos propios**: máquinas virtuales, contenedores y una red inalámbrica de laboratorio levantada por mí. **No se atacó ningún dispositivo de terceros ni red no autorizada.** Este proyecto es un ejercicio académico de la asignatura de Seguridad Informática.

---

## Sobre este proyecto

Auditoría de seguridad de extremo a extremo bajo un enfoque de **explotación controlada y remediación**, cubriendo los cuatro frentes de la Unidad 2:

| # | Ejercicio | Estado |
|---|-----------|--------|
| 1 | Auditoría y hardening de red inalámbrica | ✅ Completado |
| 2 | MITM, cifrado y defensa en tránsito | ✅ Completado |
| 3 | Seguridad en el desarrollo web (OWASP Top 10) | ✅ Completado |
| 4 | Informe técnico de auditoría | ✅ Completado |

---

## Ejercicio 1 — Red Inalámbrica

Laboratorio inalámbrico levantado **dentro de Kali Linux**, sin hardware WiFi físico, emulando radios por software con el módulo del kernel **`mac80211_hwsim`**.

```
┌─────────────────────────────────────────────┐
│              KALI LINUX (VM)                  │
│                                               │
│   [ wlan0 ]  <- AP (hostapd, WPA2/WPA3)       │
│   [ wlan1 ]  <- Cliente (wpa_supplicant)      │
│   [ wlan2 ]  <- Atacante (modo monitor)       │
│        └── airodump / aireplay / aircrack     │
│                                               │
│         mac80211_hwsim  (radios virtuales)    │
└─────────────────────────────────────────────┘
```

- [x] AP propio WPA2-PSK con clave débil de prueba
- [x] Captura del handshake (deauth controlado + verificación)
- [x] Ataque de diccionario y medición de tiempos por complejidad
- [x] Comparativa técnica **WEP vs WPA2 (KRACK) vs WPA3 (SAE)**
- [x] Hardening: **WPA3-SAE + PMF (802.11w) + AP isolation**
- [x] Evidencia (capturas, logs, tiempos)

**Evaluación de robustez — resistencia según complejidad de la clave:**

| Clave | Complejidad | Tiempo de crackeo | Resultado |
|-------|-------------|-------------------|-----------|
| `password123` | Débil | ~1 seg | 🔓 Encontrada |
| `camila2010` | Media | ~17 min 50 s | 🔓 Encontrada |
| `Zx7$Kp9Qm2v` | Fuerte | Agota el diccionario | 🔒 No encontrada |

---

## Ejercicio 2 — MITM, Cifrado y Defensa en Tránsito

Red IP aislada en Docker (`172.30.0.0/24`) con víctima, servidor y atacante.

- [x] **ARP spoofing** (arpspoof) entre víctima y servidor
- [x] Interceptación de **credenciales HTTP en texto plano** (Wireshark)
- [x] **Defensa con TLS**: el mismo tráfico, cifrado e ilegible
- [x] Explicación de SSL stripping, certificado autofirmado y **HSTS**
- [x] Justificación criptográfica del handshake TLS (intercambio de claves, cifrado simétrico, hash)

| Escenario | ¿Interceptado? | Contenido visible |
|-----------|:--:|-------------------|
| HTTP | Sí | `usuario=admin&password=...` legible |
| HTTPS (TLS) | Sí | `Application Data` cifrada e ilegible |

---

## Ejercicio 3 — Seguridad Web (OWASP Top 10)

Aplicación vulnerable **OWASP DVWA** en Docker. Cada vulnerabilidad fue **explotada → remediada en el código → verificada**, con un **commit independiente por corrección**.

| # | Vulnerabilidad | OWASP | CWE | Remediación |
|---|----------------|-------|-----|-------------|
| 1 | SQL Injection | A03 | CWE-89 | Consultas parametrizadas |
| 2 | XSS Almacenado | A03 | CWE-79 | `htmlspecialchars()` |
| 3 | Command Injection | A03 | CWE-78 | Validación IP + `escapeshellarg()` |
| 4 | File Inclusion (LFI) | A05 | CWE-98 | Lista blanca de archivos |
| 5 | Hashing MD5 | A02 | CWE-327 | `bcrypt` (`password_hash`) |

> El código y las correcciones están en [`ej3-webapp/`](./ej3-webapp). El historial de commits muestra el estado vulnerable base y cada fix por separado.

---

## Ejercicio 4 — Informe Técnico de Auditoría

Informe profesional de pentest (estilo **PTES / OWASP Testing Guide**) que consolida los hallazgos:

- Resumen ejecutivo (no técnico)
- Alcance y metodología
- Hallazgos detallados con **severidad CVSS** y pasos de reproducción
- Mapeo a **MITRE ATT&CK** (T1557, T1110, T1190, T1040)
- Recomendaciones de remediación priorizadas

---

## Stack técnico

| Categoría | Herramientas |
|-----------|--------------|
| Sistema | Kali Linux (en VM) |
| Red inalámbrica | `mac80211_hwsim`, `hostapd`, `wpa_supplicant`, Aircrack-ng |
| MITM / tránsito | `arpspoof`, Ettercap, `tcpdump`, Wireshark, OpenSSL |
| Seguridad web | Docker, OWASP DVWA, John the Ripper |
| Control de versiones | Git |

---

## Estructura del repositorio

```
Proyecto-2-seguridad/
├── README.md
├── ej3-webapp/        <- codigo DVWA + remediaciones (commits por fix)
└── ...                <- evidencias e informe tecnico
```

---

## Autor

**Juan Machuca Araya** — Ingeniería en Computación, Universidad de Talca
Asignatura: Seguridad Informática · Prof. Ricardo Pérez

---

<div align="center">

**Auditar para proteger · Romper para entender**

</div>
