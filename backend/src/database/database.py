from database import db_connection as cnn

# SELECTION :------------------------------------------------------
def gettagid(tid):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT tagid FROM tags WHERE tagid = %s"
    mycursor.execute(sql, (tid,))
    tagid = mycursor.fetchone()
    mydb.close()
    if tagid:
        print('>> tag Valide')
        return True
    else:
        print('>> tag Non Valide')
        return False

def getidv(tagid):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT id FROM tags WHERE tagid=%s ;"
    mycursor.execute(sql, (tagid,))
    idv = mycursor.fetchone()[0]
    mydb.close()
    return idv

def getid(idv):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT id FROM vehicules WHERE idv = %s AND dateS IS NULL AND heurS IS NULL AND duree IS NULL;"
    mycursor.execute(sql, (idv,))
    id = mycursor.fetchone()[0]
    mydb.close()
    return id

def getdsp():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT dispo FROM complet"
    mycursor.execute(sql)
    dsp = mycursor.fetchone()[0]
    mydb.close()
    return dsp

def getcap():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT capacite FROM complet"
    mycursor.execute(sql)
    cap = mycursor.fetchone()[0]
    mydb.close()
    return cap

def getcmp():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT cmp FROM complet"
    mycursor.execute(sql)
    cmp = mycursor.fetchone()[0]
    mydb.close()
    return cmp

def getduree(id):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT duree FROM vehicules WHERE id = %s;"
    mycursor.execute(sql, (id,))
    duree = mycursor.fetchone()[0]
    mydb.close()
    print(f'>> duree ={duree}')
    return duree

# INSERTION :------------------------------------------------------
def insertion(iidv, idateE, iheurE):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    insert = "INSERT INTO vehicules (idv, dateE, heurE) VALUES (%s,%s,%s)"
    mycursor.execute(insert, (iidv, idateE, iheurE))
    mydb.commit()
    print(f'>> insert entree    date: {idateE}    heure: {iheurE}')

# MODIFICATION :------------------------------------------------------
def modification(udateS, uheurS, uid, uidv):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    update = "UPDATE vehicules SET dateS=%s, heurS=%s WHERE id = %s AND idv = %s;"
    mycursor.execute(update, (udateS, uheurS, uid, uidv))
    mydb.commit()
    print(f'>> update sortie    date: {udateS}    heure: {uheurS}')

def duree(uid, uidv):
    mydb = cnn.connexion()
    updated = "UPDATE vehicules SET duree = TIMESTAMPDIFF(MINUTE, CONCAT(dateE, ' ', heurE), CONCAT(dateS, ' ', heurS)) WHERE id = %s AND idv = %s;"
    mycursor = mydb.cursor()
    mycursor.execute(updated, (uid, uidv))
    mydb.commit()
    print('>> update duree')

def inccdsp():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "UPDATE complet SET cmp = CASE WHEN dispo = 0 THEN 'True' ELSE 'False' END ,dispo = dispo + 1;"
    mycursor.execute(sql)
    mydb.commit()

def deccdsp():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "UPDATE complet SET cmp = CASE WHEN dispo = 0 THEN 'True' ELSE 'False' END ,dispo = dispo - 1;"
    mycursor.execute(sql)
    mydb.commit()

def updatedsp():
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "UPDATE complet SET cmp = CASE WHEN dispo = 0 THEN 'True' ELSE 'False' END;"
    mycursor.execute(sql)
    mydb.commit()

def uplace(place, etat):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "UPDATE statut SET etat=%s WHERE place=%s;"
    mycursor.execute(sql, (etat, place))
    mydb.commit()
    print(f'>> {place} : {etat}')

def existe(idv, etat):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "UPDATE tags SET existant = %s WHERE id = %s; "
    mycursor.execute(sql, (etat, idv))
    mydb.commit()
    print(f'>> update existance {idv} : {etat}')

def existance(idv):
    mydb = cnn.connexion()
    mycursor = mydb.cursor()
    sql = "SELECT existant FROM tags WHERE id = %s;"
    mycursor.execute(sql, (idv,))
    res = mycursor.fetchone()[0]
    mydb.close()
    print(f'>> res ={res}')
    if res == 'oui':
        return True
    else:
        return False
