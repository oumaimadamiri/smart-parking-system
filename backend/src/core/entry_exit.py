import RPi.GPIO as GPIO
from mfrc522 import SimpleMFRC522
from time import sleep
import spidev
from hardware import lcd, buzzer
from utils import date_utils as date
from hardware import servo as sg90
from database import database as bd

csS = 13
csE = 15

irE = 31
irS = 40

leR = 36
leY = 37
leG = 38

lsR = 33
lsY = 35
lsG = 7

l1= 12
l2= 10
l3= 8

i1= 11
i2= 29
i3= 18

GPIO.setmode(GPIO.BOARD)
irs = [irE, irS, i1, i3, i2]
leds_entree = [leR, leY, leG]
leds_sortie = [lsR, lsY, lsG]
leds_rst = [csS, csE]
leds_place = [l1, l3, l2]

for i in irs:
    GPIO.setup(i, GPIO.IN)

for j in leds_entree + leds_sortie + leds_rst + leds_place:
    GPIO.setup(j, GPIO.OUT)

spi = spidev.SpiDev()
spi.open(0, 0)
spi.max_speed_hz = 1000000
reader = SimpleMFRC522()

def alum(ledOn, all_leds):
    for led in all_leds:
        if led == ledOn:
            GPIO.output(led, GPIO.HIGH)
        else:
            GPIO.output(led, GPIO.LOW)

def read_tag(module):
    GPIO.output(csS, GPIO.LOW if module == 1 else GPIO.HIGH)
    GPIO.output(csE, GPIO.LOW if module == 2 else GPIO.HIGH)

    while True:
        reader = SimpleMFRC522()
        id, text = reader.read_no_block()
        if id is not None:
            return id

def entree_sortie_gestion():
    while True:
        alum(leR, leds_entree)
        alum(lsR, leds_sortie)
        if GPIO.input(irE) == GPIO.LOW:
            entree(1)
        elif GPIO.input(irS) == GPIO.LOW:
            sortie(2)
        sleep(0.05)

def lcd_gestion():
    lcd.aff_nbr(bd.getcap(), bd.getdsp())
    lcd.stops()
    lcd.aff_lcds('  SUR PARKING   ',f'       {bd.getcap()-bd.getdsp()}')
'''
def gestion_buzzer(etat):
    while True:
        if etat == 'valide':
            buzzer.valide()
            buzzer.cls_buzzer()
        if etat == 'nonValide':
            buzzer.nonValide()
            buzzer.cls_buzzer()
'''

'''
start_time = time.time()
if time.time() - start_time >= 10:
                        GPIO.output(leR, GPIO.HIGH)
                        sleep(0.05)
'''

def entree(choice):
    print('>> Véhicule detecté à l\'entrée')
    bd.updatedsp()
    if GPIO.input(irE) == GPIO.LOW:
        alum(leY, leds_entree)
        sleep(0.05)
        tagid = read_tag(choice)
        print(f'>> parking complete = {bd.getcmp()}')
        if bd.gettagid(tagid) and bd.getcmp() =='False' and not bd.existance(bd.getidv(tagid)):
            buzzer.valide()
            alum(leG, leds_entree)
            sg90.ouvrir_barriere()
            j = 0
            while j<1:
                if GPIO.input(irS) == GPIO.LOW:
                    z = 0
                    while z<1:
                        if GPIO.input(irS) == GPIO.HIGH:
                            sg90.fermer_barriere()
                            dateE, heurE = date.dateNow()
                            idv = bd.getidv(tagid)
                            bd.insertion(idv,dateE, heurE)
                            bd.existe(idv,'oui')
                            bd.deccdsp()
                            bd.updatedsp()
                            lcd.stops()
                            lcd.aff_lcds('  SUR PARKING   ',f'       {bd.getcap()-bd.getdsp()}')
                            
                            if bd.getcmp() == 'False':
                                lcd.aff_nbr(bd.getcap(), bd.getdsp())
                            else:
                                lcd.aff_lcde('  PARKING       ','       COMPLET  ')
                                sleep(1)
                                lcd.aff_nbr(bd.getcap(), bd.getdsp())
                            z = 2
                    j = 2
        else:
            bd.updatedsp()
            '''
            for k in range(3):
                alum(leR, leds_entree)
                sleep(0.3)
                GPIO.output(leR,GPIO.LOW)
                sleep(0.3)
            '''
            buzzer.nonValideE()
            k = 0
            while k < 1:
                if GPIO.input(irE) == GPIO.LOW:
                    entree(1)
                else:
                    GPIO.output(leY, GPIO.LOW)
                k = 2
    else:
        alum(leR, leds_entree)
    sleep(0.05)

def sortie(choice):
    print('>> Véhicule detecté a la sortie')
    bd.updatedsp()
    if GPIO.input(irS) == GPIO.LOW:
        alum(lsY, leds_sortie)
        sleep(0.05)
        tagid= read_tag(choice)

        print(f'>> parking complete = {bd.getcmp()}')
        if bd.gettagid(tagid) and bd.getdsp() !=bd.getcap() and bd.existance(bd.getidv(tagid)):
            buzzer.valide()
            alum(lsG, leds_sortie)
            sg90.ouvrir_barriere()
            j = 0
            while j < 1:
                if GPIO.input(irE) == GPIO.LOW:
                    sg90.fermer_barriere()
                    dateS, heurS = date.dateNow()
                    idv = bd.getidv(tagid)
                    id = bd.getid(idv)
                    bd.modification(dateS, heurS, id, idv)
                    bd.existe(idv,'non')
                    bd.duree(id, idv)
                    lcd.stops()
                    lcd.aff_duree(bd.getduree(id))
                    alum(lsR, leds_sortie)
                    sleep(2)
                    bd.inccdsp()
                    lcd.aff_nbr(bd.getcap(), bd.getdsp())
                    lcd.stops()
                    lcd.aff_lcds('  SUR PARKING   ',f'       {bd.getcap()-bd.getdsp()}')
                    j = 2
        else:
            bd.updatedsp()
            lcd.aff_nbr(bd.getcap(),bd.getdsp())
            buzzer.nonValideS()
            k = 0
            while k < 1:
                if GPIO.input(irS) == GPIO.LOW:
                    sortie(2)
                else:
                    GPIO.output(lsY, GPIO.LOW)
                k = 2
    else:
        alum(lsR, leds_sortie)
    sleep(0.05)

def gererLed():
        pstate1 = None
        pstate3 = None
        pstate2 = None
        while True:
            cstate1 = GPIO.input(i1)
            cstate3 = GPIO.input(i3)
            cstate2 = GPIO.input(i2)

            if cstate1 != pstate1:
                if cstate1 == GPIO.LOW:
                    GPIO.output(l1, GPIO.LOW)
                    bd.uplace('PLACE1', 'occupe')
                else:
                    GPIO.output(l1, GPIO.HIGH)
                    bd.uplace('PLACE1', 'disponible')

                pstate1 = cstate1
            sleep(0.1)

            if cstate2 != pstate2:
                if cstate2 == GPIO.LOW:
                    GPIO.output(l2, GPIO.LOW)
                    bd.uplace('PLACE2', 'occupe')
                else:
                    GPIO.output(l2, GPIO.HIGH)
                    bd.uplace('PLACE2', 'disponible')

                pstate2 = cstate2
            sleep(0.1)

            if cstate3 != pstate3:
                if cstate3 == GPIO.LOW:
                    GPIO.output(l3, GPIO.LOW)
                    bd.uplace('PLACE3', 'occupe')
                else:
                    GPIO.output(l3, GPIO.HIGH)
                    bd.uplace('PLACE3', 'disponible')

                pstate3 = cstate3
            sleep(0.1)

def stop():
    GPIO.cleanup()
