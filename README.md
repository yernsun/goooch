# 使用Bootstrap v5还原该视觉稿，并开发为Wordpress 主题
- 主题皮肤名字为goooch, 路径为goooch
- 入口为index.php
- 主题需要支持文章分类、标签、特色图片、评论等常见功能
- 主题需要响应式设计，适配移动端和桌面端
- 使用Bootstrap v5的栅格系统和组件来实现布局和样式
- 主题需要包含一个自定义的导航菜单，支持多级下拉菜单
- 主题需要包含一个页脚区域，显示版权信息和社交媒体链接
- 需要按照Wordpress主题开发的最佳实践来组织文件和代码
- 主题需要包含一个自定义的404错误页面
- 需要支持多语言翻译，使用Wordpress的国际化函数
- slide 使用 Bootstrap 的 Carousel 组件实现
- 对于识别出来的非全屏card的slide，要求在移动端显示单列卡片布局，在桌面端显示三列卡片布局
- 主题css需要包含设计稿中的配色方案，字体样式，按钮样式等细节

# 新增Post Types 和 分类法
## Support Post Type （类似文章类型）
Support Post Type 包含以下
- FAQ 分类法
- User Guard 分类法
- 使用 posts-support.php 模板文件来显示 Support 文章列表
- URL 结构为 /support/{support-slug}


## News Post Type （类似文章类型）
- News Post Type
- 使用 posts-news.php 模板文件来显示 News 文章列表
- posts-news-single.php 模板文件来显示 News 文章详情
- URL 结构为 /news/{news-slug}

## Product Post Type（类似Page类型）
- Product Post Type
- 使用 page-product.php 模板文件来显示 Product 页面
- URL 结构为 /{product-slug}



# 设计稿路径：designs/

所有设计稿均为png格式
icon直接从png中提取，不需要额外提供icon文件
如果有下拉菜单的设计稿，均为hover状态下的设计稿，请使用符合Bootstrap的下拉菜单组件实现

## 主页设计稿 home：
- home.png 首页默认样式
- home_support_dropdown.png hover至support显示下拉菜单

## News 页面设计稿 news：
- news_list.png 新闻列表页
- news_detail.png 新闻文章页

## Support 页面设计稿 support：
- support_faq.png FAQ 列表页
- support_detail.png Support 文章页
- support_user_guard_search.png 用户支持搜索页

## About等页面复用 Support 详情页设计稿， support_detail.png Support 文章页

# 提供语言包

- languages/goooch.pot
- languages/zh_CN.po
- languages/zh_CN.mo
- languages/en_US.po
- languages/en_US.mo
- languages/ja_JP.po
- languages/ja_JP.mo


