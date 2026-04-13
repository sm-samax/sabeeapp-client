# Sabeeapp Client

PHP implementation of Sabeeapp API client.
This project serves as a general purpose library 
to help partners build their own Sabeeapp integrations.
The official documentation can be found here: https://connect.sabeeapp.com.

## Usage

After an API key was obtained, one can use the client as follows:

```
        $client = new SabeeappClient('your api key goes here');
        $sabeeappResponse = $client->getHotelInventory();
        
        if($sabeeappResponse->getSuccess()) {
            // do something with the data later
            $hotelInventory = $sabeeappResponse->getData();
        } else {
            // handle errors later
            $errors = $sabeeappResponse->getErrors();
        }
```
The tests provide more examples on how to use the client.

If one wants to run the tests, the `.env` file needs to be set up as in the example.
Then just run:
```
composer test
```

## Footnote

This library is under development. Right now only the following Sabeeapp endpoints are supported:
- Hotel Inventory
- Room type list
- Rate plan list
- Booking availability
- Booking list