import mysql.connector

def connexion():
    mydb = mysql.connector.connect(
    host="localhost",
    user="badr",
    password="mdp2024",
    database="parking"
    )
    return mydb
