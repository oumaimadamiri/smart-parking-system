# 🔌 Guide de Câblage (Wiring)

Ce document référence le mappage des pins GPIO utilisés par le Raspberry Pi pour interagir avec l'ensemble des capteurs et actionneurs de la maquette du système de parking intelligent.

**Avertissement :** Le mode de numérotation utilisé dans le code Python est `GPIO.BOARD` (numérotation physique des broches sur la carte, de 1 à 40).

## Capteurs Infrarouges (IR)
| Emplacement | Nom Variable | Pin (BOARD) | Mode |
|-------------|--------------|-------------|------|
| Porte Entrée | `irE` | **31** | IN |
| Porte Sortie | `irS` | **40** | IN |
| Place 1 | `i1` | **11** | IN |
| Place 2 | `i2` | **29** | IN |
| Place 3 | `i3` | **18** | IN |

## LEDs de Signalisation
| Emplacement | Couleur | Nom Variable | Pin (BOARD) | Mode |
|-------------|---------|--------------|-------------|------|
| **Entrée** | 🔴 Rouge | `leR` | **36** | OUT |
| **Entrée** | 🟡 Jaune | `leY` | **37** | OUT |
| **Entrée** | 🟢 Vert | `leG` | **38** | OUT |
| **Sortie** | 🔴 Rouge | `lsR` | **33** | OUT |
| **Sortie** | 🟡 Jaune | `lsY` | **35** | OUT |
| **Sortie** | 🟢 Vert | `lsG` | **7** | OUT |
| **Place 1** | 🔴/🟢 (Dispo) | `l1` | **12** | OUT |
| **Place 2** | 🔴/🟢 (Dispo) | `l2` | **10** | OUT |
| **Place 3** | 🔴/🟢 (Dispo) | `l3` | **8** | OUT |

## Lecteurs RFID (RC-522)
Les lecteurs RFID communiquent en **SPI**. Les pins MOSI, MISO et SCLK sont partagés par les deux lecteurs. Seuls les pins *Chip Select (SDA/CS)* diffèrent pour permettre au Raspberry Pi de lire chaque lecteur indépendamment.

| Fonction | Pin (BOARD) | Pin Standard SPI |
|----------|-------------|------------------|
| **SDA / CS (Entrée)** | **15** | `csE` (GPIO 22) |
| **SDA / CS (Sortie)** | **13** | `csS` (GPIO 27) |
| **MOSI** | 19 | GPIO 10 (SPI_MOSI) |
| **MISO** | 21 | GPIO 9 (SPI_MISO) |
| **SCLK** | 23 | GPIO 11 (SPI_CLK) |
| **RST** | 22 | GPIO 25 (Optionnel) |
| **GND** | GND | - |
| **3.3V** | 3V3 | - |

## Écrans LCD (I2C)
Les écrans LCD utilisent le protocole **I2C**. Ils sont connectés en parallèle sur les mêmes pins SDA et SCL. L'adresse I2C permet de les différencier.

| Fonction | Pin (BOARD) | Info |
|----------|-------------|------|
| **SDA** | **3** | I2C SDA (GPIO 2) |
| **SCL** | **5** | I2C SCL (GPIO 3) |
| **VCC** | 5V | - |
| **GND** | GND | - |

* Adresses I2C typiques : `0x27` (Entrée) et `0x26` (Sortie).

## Actionneurs & Alarme
| Composant | Nom Variable | Pin (BOARD) | Mode (PWM) |
|-----------|--------------|-------------|------------|
| **Servomoteur (Barrières)** | `servo_pin` | **32** | OUT (50Hz) |
| **Buzzer Actif** | `pin_buzzer` | **16** | OUT (2000Hz) |

---
**Note de sécurité :** Veillez toujours à éteindre le Raspberry Pi avant de brancher ou débrancher des câbles (les ports GPIO n'étant pas protégés contre les courts-circuits).
