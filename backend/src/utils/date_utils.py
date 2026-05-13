import datetime

def dateNow():
    dateN = datetime.date.today().strftime('%Y-%m-%d')
    heurN = datetime.datetime.now().time().strftime('%H:%M:%S')
    return dateN, heurN
