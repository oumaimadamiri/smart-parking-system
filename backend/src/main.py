import RPi.GPIO as GPIO
import time, os, sys, threading
from hardware import servo, buzzer, lcd as l
from core import entry_exit as es

def main():
    print(">> Le Système Fonctionne")
    sys.stderr = open(os.devnull, 'w')
    GPIO.setwarnings(False)
    GPIO.setmode(GPIO.BOARD)
    try:
        thread_entree_sortie = threading.Thread(target=es.entree_sortie_gestion)
        thread_entree_sortie.daemon = True
        thread_entree_sortie.start()

        thread_lcd = threading.Thread(target=es.lcd_gestion)
        thread_lcd.daemon = True
        thread_lcd.start()

        thread_code1 = threading.Thread(target=es.gererLed)
        thread_code1.daemon = True
        thread_code1.start()

        while True:
            time.sleep(1)

    except KeyboardInterrupt:
        servo.stop()
        buzzer.stop()
        es.stop()
        l.stope()
        l.stops()
        GPIO.cleanup()
        sys.stderr = open(os.devnull, 'w')

if __name__ == "__main__":
    main()