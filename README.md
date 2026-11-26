<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0d1117,100:00FF9C&height=220&section=header&text=Proyecto%20Unidad%202&fontSize=48&fontColor=FFFFFF&fontAlignY=38&animation=fadeIn&desc=Seguridad%20Informatica%20//%20Auditoria%20%26%20Hardening&descSize=18&descAlignY=58" width="100%" alt="banner" />

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=700&size=26&duration=2800&pause=900&color=00FF9C&center=true&vCenter=true&width=820&height=80&lines=Auditoria+de+Redes+Inalambricas;Capturando+handshakes+WPA2+%2F+WPA3;WEP+%E2%86%92+WPA2+%E2%86%92+WPA3;Hardening+%26+Pentesting+en+laboratorio+propio" alt="typing banner" />

<br>

![Estado](https://img.shields.io/badge/estado-en_desarrollo-00FF9C?style=for-the-badge)
![Kali](https://img.shields.io/badge/Kali_Linux-557C94?style=for-the-badge&logo=kalilinux&logoColor=white)
![Wireshark](https://img.shields.io/badge/Wireshark-1679A7?style=for-the-badge&logo=wireshark&logoColor=white)
![Laboratorio](https://img.shields.io/badge/Laboratorio-VM_aislada-0B3D2E?style=for-the-badge)

</div>

---

> ### Aviso ético y de alcance
> **Todo** el trabajo ofensivo de este repositorio se ejecuta **exclusivamente sobre activos propios**: máquinas virtuales, contenedores y una red inalámbrica de laboratorio levantada por mí. **No se ataca ningún dispositivo de terceros ni red no autorizada.** Este proyecto es un ejercicio académico de la asignatura de Seguridad Informática.

---

## Sobre este proyecto

Auditoría de seguridad de extremo a extremo bajo un enfoque de **explotación controlada y remediación**, cubriendo los cuatro frentes de la Unidad 2:

| # | Ejercicio | Estado |
|---|-----------|--------|
| 1 | Auditoría y hardening de red inalámbrica | **En curso** |
| 2 | MITM, cifrado y defensa en tránsito | Pendiente |
| 3 | Seguridad en el desarrollo web (OWASP Top 10) | Pendiente |
| 4 | Informe técnico de auditoría | Pendiente |

---

<div align="center">

<img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=22&pause=1200&color=39FF14&center=true&vCenter=true&width=640&height=50&lines=FASE+01+//+Auditoria+de+Red+Inalambrica" alt="fase 01" />

</div>

## Ejercicio 1 — Auditoría y Hardening de Red Inalámbrica

> Actualmente implementando este ejercicio dentro de una máquina virtual.

### Entorno de laboratorio

Todo corre **dentro de Kali Linux**, sin hardware WiFi físico: se emulan radios inalámbricas por software con el módulo del kernel **`mac80211_hwsim`**. Esto crea interfaces `wlanX` virtuales capaces de operar en modo monitor, inyectar tráfico y completar el 4-way handshake — un entorno totalmente propio, aislado y reproducible.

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

### Roadmap del Ejercicio 1

- [ ] Montar punto de acceso propio (WPA2-PSK con clave débil de prueba)
- [ ] Capturar el handshake WPA2/WPA3 (deauth controlado + verificación)
- [ ] Ataque de diccionario / fuerza bruta y medición de tiempos por complejidad
- [ ] Comparativa técnica **WEP vs WPA2 (KRACK) vs WPA3 (SAE/Dragonfly)**
- [ ] Implementar ≥3 contramedidas de hardening y demostrar su efecto
- [ ] Recopilar evidencia (capturas, logs, tiempos)

### Vista previa de la sesión

```console
┌──(kali㉿kali)-[~/proyecto2-seguridad/ej1-wifi]
└─$ sudo modprobe mac80211_hwsim radios=3

┌──(kali㉿kali)-[~/proyecto2-seguridad/ej1-wifi]
└─$ iw dev | grep Interface
        Interface wlan0
        Interface wlan1
        Interface wlan2

┌──(kali㉿kali)-[~/proyecto2-seguridad/ej1-wifi]
└─$ sudo airodump-ng wlan2mon
 CH  6 ][ Elapsed: 12 s ][ WPA handshake: AA:BB:CC:DD:EE:FF
 BSSID              PWR  Beacons   ENC  CIPHER  AUTH  ESSID
 AA:BB:CC:DD:EE:FF  -31      142   WPA2  CCMP   PSK   LAB_INSEGURA

┌──(kali㉿kali)-[~/proyecto2-seguridad/ej1-wifi]
└─$ aircrack-ng -w rockyou.txt captura-01.cap
 [00:00:03] Keys tested... KEY FOUND! [ password123 ]
```

---

## Stack técnico

| Categoría | Herramientas |
|-----------|--------------|
| Sistema | Kali Linux (en VM) |
| Radios virtuales | `mac80211_hwsim` |
| Punto de acceso | `hostapd`, `dnsmasq` |
| Captura / ataque | Aircrack-ng (`airodump-ng`, `aireplay-ng`, `aircrack-ng`) |
| Análisis | Wireshark / `tshark` |
| Control de versiones | Git |

---

## Estructura del repositorio

```
proyecto2-seguridad/
├── README.md
├── ej1-wifi/          <- en desarrollo
├── ej2-mitm/
├── ej3-webapp/
└── ej4-informe/
```

---

## Autor

**Juan Cristóbal Machuca Araya** — Ingeniería en Computación, Universidad de Talca
Asignatura: Seguridad Informática · Prof. Ricardo Pérez

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:00FF9C,100:0d1117&height=120&section=footer&text=Auditar%20para%20proteger%20//%20Romper%20para%20entender&fontSize=18&fontColor=FFFFFF&fontAlignY=70&animation=twinkling" width="100%" alt="footer" />
