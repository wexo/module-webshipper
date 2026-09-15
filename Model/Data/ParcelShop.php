<?php

namespace Wexo\Webshipper\Model\Data;

use Magento\Framework\DataObject;
use Wexo\Webshipper\Api\Data\ParcelShopInterface;

class ParcelShop extends DataObject implements ParcelShopInterface
{
    /**
     * @inheritDoc
     */
    public function getNumber(): ?string
    {
        return $this->getData(static::NUMBER);
    }

    /**
     * @inheritDoc
     */
    public function setNumber($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::NUMBER, $string);
    }

    /**
     * @inheritDoc
     */
    public function getCompanyName(): ?string
    {
        return $this->getData(static::COMPANY_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setCompanyName($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::COMPANY_NAME, $string);
    }

    /**
     * @inheritDoc
     */
    public function getStreetName(): ?string
    {
        return $this->getData(static::STREET_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setStreetName($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::STREET_NAME, $string);
    }

    /**
     * @inheritDoc
     */
    public function getZipCode(): ?string
    {
        return $this->getData(static::ZIP_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setZipCode($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::ZIP_CODE, $string);
    }

    /**
     * @inheritDoc
     */
    public function getCity(): ?string
    {
        return $this->getData(static::CITY);
    }

    /**
     * @inheritDoc
     */
    public function setCity($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::CITY, $string);
    }

    /**
     * @inheritDoc
     */
    public function getCountryCode(): ?string
    {
        return $this->getData(static::COUNTRY_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setCountryCode($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::COUNTRY_CODE, $string);
    }

    /**
     * @inheritDoc
     */
    public function getLongitude(): ?string
    {
        return $this->getData(static::LONGITUDE);
    }

    /**
     * @inheritDoc
     */
    public function setLongitude($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::LONGITUDE, $string);
    }

    /**
     * @inheritDoc
     */
    public function getLatitude(): ?string
    {
        return $this->getData(static::LATITUDE);
    }

    /**
     * @inheritDoc
     */
    public function setLatitude($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::LATITUDE, $string);
    }

    /**
     * @inheritDoc
     */
    public function getOpeningHours(): ?string
    {
        return $this->getData(static::OPENING_HOURS);
    }

    /**
     * @inheritDoc
     */
    public function setOpeningHours($string): \Wexo\Shipping\Api\Data\ParcelShopInterface
    {
        return $this->setData(static::OPENING_HOURS, $string);
    }
}
