# mon-captcha
php验证码库

- 支持图像拖拽、数字、英文字符、数学计算、中文等多种图片验证码类型
- 支持自定义验证码存储驱动
- 支持自定义扩展验证码类型

#### 安装

```bash
composer require mongdch/mon-captcha
```


#### 环境要求

- PHP >= 7.4
- GD 扩展
- GD 未编译 FreeType（如部分 static-php 精简构建）时，自动降级使用内置字形图集 `src/ttf/glyphs.png` 绘制字符，覆盖可打印 ASCII；
  修改字体或字符集后执行 `php example/generate_glyphs.php` 重新生成图集


#### 版本

##### 1.3.0

* 全新版本，重构所有代码，使用方式请查看`example`目录


##### 1.2.3

* 优化业务，增加`setConfig`、`setStore`方法
* 更新依赖
* 更新字体库

##### 1.2.2

* 修正使用`__set`魔术方法设置`store`自定义存储引擎无效的BUG

##### 1.2.1

* 优化代码
* 增加 `CaptchaStore` 存储接口类

##### 1.2.0

* 优化验证码输出方式，支持任意框架

##### 1.1.1

* 增强对LAF框架的支持

##### 1.1.0

* 优化代码，增加验证码类型

##### 1.0.0

* 发布第一个版本
