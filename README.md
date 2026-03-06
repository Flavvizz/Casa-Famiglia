# Casa Famiglia

La piattaforma deve:
conservare i dati dei tutor, conoscere le dimensioni dell'edificio (m^2), capienza massima di residenti;

dati tutor:
- denominazione
- cf

Questi dati vengono salvati all'interno di un json di questo tipo:
```json
{
    "casafamiglia": [
        {
            "tutor": [
                {
                    "denominazione": "Harsh Kumar",
                    "cf": "jnakmifn76e88"
                },
                {
                    "denominazione": "Francesco Tersigni",
                    "cf": "FGATBJ658BGG870"
                }
            ],
            "dimensioni": 67,
            "capienza": 21
        },
        {
            "tutor": [
                {
                    "denominazione": "Flavio Giannini",
                    "cf": "GNNFLV07P26E958P"
                }
            ],
            "dimensioni": 69,
            "capienza": 88
        }
    ]   
}
```

# Local dev

Per far partire il sito in locale bisogna scaricare l'interprete PHP e dare il comando: 
```sh
php -S 127.0.0.1:80
```


