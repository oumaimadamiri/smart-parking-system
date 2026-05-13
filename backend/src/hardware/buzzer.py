import RPi.GPIO as GPIO
from time import sleep
from core import entry_exit as es

pin_buzzer = 16

GPIO.setmode(GPIO.BOARD)
GPIO.setup(pin_buzzer, GPIO.OUT)

frq_pwm = 2000
pwm = GPIO.PWM(pin_buzzer, frq_pwm)
pwm.start(0) 

def valide():
    pwm.ChangeFrequency(2000)
    pwm.ChangeDutyCycle(50)
    sleep(0.3)
    pwm.ChangeDutyCycle(0)

def nonValideE():
    for i in range(4):
        pwm.ChangeFrequency(2000)
        pwm.ChangeDutyCycle(50)
        es.alum(es.leR, es.leds_entree)
        sleep(0.3)
        pwm.ChangeDutyCycle(0)
        GPIO.output(es.leR,GPIO.LOW)
        sleep(0.3)

def nonValideS():
    for i in range(4):
        pwm.ChangeFrequency(2000)
        pwm.ChangeDutyCycle(50)
        es.alum(es.lsR, es.leds_sortie)
        sleep(0.3)
        pwm.ChangeDutyCycle(0)
        GPIO.output(es.lsR,GPIO.LOW)
        sleep(0.3)

def stop():
    pwm.stop()
    GPIO.cleanup()
