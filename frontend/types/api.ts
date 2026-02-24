/**
 * โครงสร้างข้อมูลจาก Laravel API (สอดคล้องกับ Blade/Controller)
 */

export type ImageAttachment = {
  img_url?: string;
  img_id?: number;
};

export type CategoryItem = {
  id: number;
  name: string;
  slug?: string;
  icon?: string;
  mobile_icon?: string | null;
  status?: number;
};

export type ServiceItem = {
  id: number;
  title: string;
  image: number | string;
  price: string | number;
  seller_id: number;
  slug?: string;
  reviews_for_mobile?: ReviewItem[];
};

export type ReviewItem = {
  id: number;
  rating: number;
  message?: string;
  buyer_name?: string;
  buyer_image?: string | null;
};

export type SliderItem = {
  id?: number;
  background_image: number | string;
  title?: string;
  sub_title?: string;
  service_id?: number;
};

/** Response จาก /slider */
export type SliderResponse = {
  success?: boolean;
  'slider-details'?: SliderItem[];
  image_url?: ImageAttachment[];
};

/** Response จาก /category */
export type CategoryResponse = {
  success?: boolean;
  category?: CategoryItem[];
};

/** Response จาก /top-services หรือ /latest-services */
export type ServicesListResponse = {
  success?: boolean;
  top_services?: ServiceItem[];
  latest_services?: ServiceItem[];
  service_image?: ImageAttachment[];
  service_seller_name?: (string | null)[];
  reviewer_image?: ImageAttachment[];
};

/** Response จาก /service-list/all-services (มี paginate) */
export type AllServicesResponse = {
  success?: boolean;
  all_services?: {
    data?: ServiceItem[];
    current_page?: number;
    last_page?: number;
    per_page?: number;
    total?: number;
  };
  service_image?: ImageAttachment[];
  service_seller_name?: (string | null)[];
};

/** SEO data from API (seo/page/{key} or service meta) */
export type SeoMeta = {
  page_key?: string;
  meta_title?: string | null;
  meta_description?: string | null;
  meta_keywords?: string | null;
  og_image?: string | null;
  noindex?: boolean;
};

/** Response จาก /service-details/{id} */
export type ServiceDetailsResponse = {
  success?: boolean;
  service_details?: ServiceItem & {
    description?: string;
    video?: string;
    slug?: string;
  };
  service_image?: ImageAttachment;
  meta?: SeoMeta;
  service_seller_name?: string | null;
  service_seller_image?: ImageAttachment | null;
  seller_complete_order?: number;
  seller_rating?: number;
  order_completion_rate?: number;
  seller_from?: string | null;
  seller_since?: { created_at: string } | null;
  service_includes?: { id: number; include_service_title: string }[];
  service_benifits?: { id: number; benifits: string }[];
  service_reviews?: (ReviewItem & { buyer_name?: string; buyer_image?: string | null })[];
  reviewer_image?: ImageAttachment[];
  video_url?: string | null;
};

export type CurrencyResponse = {
  currency?: {
    symbol: string;
    code: string;
    position: string;
  };
};
