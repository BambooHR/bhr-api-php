# # HolidayCreateCompanyHolidayRequestV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**global_holiday_uuid** | **string** | UUID of a global catalog entry. When supplied, the server seeds name, startDate, endDate, and countryCodes from the catalog entry; partner-supplied values override the catalog defaults. | [optional]
**name** | **string** | The name of the holiday. Required when globalHolidayUuid is not supplied. 1-255 characters. | [optional]
**start_date** | **\DateTime** | The start date of the holiday. Required when globalHolidayUuid is not supplied. | [optional]
**end_date** | **\DateTime** | The end date of the holiday. Null means a single-day holiday. Must be greater than or equal to startDate. | [optional]
**is_public** | **bool** | Whether the holiday is visible to all employees on calendars, independent of audience. Defaults to true. | [optional] [default to true]
**country_codes** | **string[]** | Country filter as ISO 3166-1 alpha-2 codes. An empty array means no country filter. When omitted on a catalog-referenced create, the catalog entry&#39;s country is used. | [optional]
**audience** | [**\BhrSdk\Model\HolidayCompanyHolidayAudienceV1**](HolidayCompanyHolidayAudienceV1.md) | Who the holiday applies to |
**holiday_pay** | **object** | Pay treatment for the holiday. Null means no special pay handling. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
