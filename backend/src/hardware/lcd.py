from RPLCD.i2c import CharLCD

addre = 0x27
addrs = 0x26

i2c_expander = 'PCF8574'

lcde = CharLCD(i2c_expander, addre, cols=16, rows=2)
lcds = CharLCD(i2c_expander, addrs, cols=16, rows=2)

def aff_lcde(l1, l2):
    lcde.write_string(l1)
    lcde.write_string(l2)

def aff_lcds(l1, l2):
    lcds.write_string(l1)
    lcds.write_string(l2)

def aff_nbr(i, j):
    l1 = f"CAPACITE    : {i} "
    l2 = f"PLACE DISPO : {j} "
    aff_lcde(l1, l2)

def aff_duree(j):
    l1 = f"    AU REVOIR   "
    l2 = f"LA DUREE: {j} MIN"
    aff_lcds(l1, l2)

def stope():
    lcde.clear()

def stops():
    lcds.clear()
