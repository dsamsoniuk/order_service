
# Soap serwis SMS

https://dev.serwersms.pl/soap/wprowadzenie


### Error codes:

```
1 - No username (check env file)
2 - No password (check env file)
3 - No path (check env file)
4 - SMSSerwer problem (check log files)
5 - Sms Service - server problem (check log files)
```

### Example

```
public function index(SMSService $service) {
    //$res = $service->request('payments_index');
    $res = $service->request('__getFunctions');
}
```