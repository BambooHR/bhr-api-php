# # CurrencyConversionRateResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | The full name of the target currency. | [optional]
**currency_code** | **string** | The code of the target currency (e.g. USD, EUR, JPY). | [optional]
**rate** | **float** | The numeric conversion rate. Null when the rate could not be fetched. | [optional]
**rate_failed** | **bool** | True when fetching the rate from the exchange-rate API failed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
