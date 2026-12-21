# # LocationResponseObjectAddress

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**address1** | **string** | Address line 1. Null for a remote location, or a location with no saved address | [optional]
**address2** | **string** | Address line 2 | [optional]
**city** | **string** | City name. Null for a remote location, or a location with no saved address | [optional]
**state_id** | **string** | State identifier. Null for a remote location, or a location with no saved address | [optional]
**state** | [**\BhrSdk\Model\LocationResponseObjectAddressState**](LocationResponseObjectAddressState.md) |  | [optional]
**zipcode** | **string** | Postal code. Null for a remote location, or a location with no saved address | [optional]
**country_id** | **string** | Country identifier. Null for a remote location, or a location with no saved address | [optional]
**country** | [**\BhrSdk\Model\LocationResponseObjectAddressCountry**](LocationResponseObjectAddressCountry.md) |  | [optional]
**timezone** | **string** | Timezone name | [optional]
**remote_location** | **bool** | Whether this is a remote location | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
