import RPi.GPIO as GPIO
from time import sleep

servo_pin = 32

GPIO.setmode(GPIO.BOARD)
GPIO.setup(servo_pin, GPIO.OUT)

servo = GPIO.PWM(servo_pin, 50)
servo.start(0)

def ouvrir_barriere():
    print('>> La barrière ouverte')
    servo.ChangeDutyCycle(7)
    sleep(1)
    servo.ChangeDutyCycle(0)

def fermer_barriere():
    print('>> La barrière fermée')
    servo.ChangeDutyCycle(2)
    sleep(1)
    servo.ChangeDutyCycle(0)

def stop():
    servo.stop()
    GPIO.cleanup()
